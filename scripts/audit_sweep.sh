#!/usr/bin/env bash
# Temporary diagnostic: static audit sweep run inside the Sail container.
DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$DIR" || exit 1
D="docker compose exec -T inotekda"

echo "########## 1. PHP LINT (app/, routes/, database/, config/, tests/) ##########"
$D bash -c "find app routes database config tests -name '*.php' -print0 | xargs -0 -n1 php -l 2>&1 | grep -v '^No syntax errors'"
echo "(lint done)"

echo
echo "########## 2. UNUSED VIEW VARS ##########"
for v in heroInovasi featuredInovasis authUserId; do
  echo "--- $v ---"
  grep -rn "$v" resources/views/ app/ | head -8
done

echo
echo "########## 3. BLADE components referenced but missing ##########"
grep -rhoE '<x-[a-z0-9._-]+' resources/views/ | sed 's/<x-//' | sort -u | while read -r c; do
  p="resources/views/components/$(echo "$c" | tr '.' '/').blade.php"
  cls="app/View/Components/$(echo "$c" | sed -r 's/(^|-)([a-z])/\U\2/g; s/-//g').php"
  if [ ! -f "$p" ] && [ ! -f "$cls" ]; then echo "MISSING: x-$c   (tried $p and $cls)"; fi
done
echo "(component check done)"

echo
echo "########## 4. Blade route() names vs defined routes ##########"
$D php artisan route:list --json > storage/framework/testing/routes.json 2>/dev/null
$D php -r '
$routes = json_decode(file_get_contents("storage/framework/testing/routes.json"), true) ?: [];
$defined = [];
foreach ($routes as $r) { if (!empty($r["name"])) $defined[$r["name"]] = true; }
$refs = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("resources/views"));
foreach ($it as $f) {
  if ($f->isFile() && str_ends_with($f->getFilename(), ".blade.php")) {
    $s = file_get_contents($f->getPathname());
    preg_match_all("/route\(\s*[\x27\"]([^\x27\"]+)[\x27\"]/", $s, $m);
    foreach ($m[1] as $n) $refs[$n][] = $f->getPathname();
  }
}
$bad = 0;
foreach ($refs as $name => $files) {
  if (!isset($defined[$name])) { echo "UNDEFINED ROUTE: $name  <- " . implode(", ", array_unique($files)) . PHP_EOL; $bad++; }
}
echo $bad === 0 ? "All Blade route() names resolve." . PHP_EOL : "($bad undefined)" . PHP_EOL;
echo "Total named routes defined: " . count($defined) . PHP_EOL;
'

echo
echo "########## 5. config/inotekda.php + AppServiceProvider gates ##########"
cat config/inotekda.php
echo "--- AppServiceProvider ---"
cat app/Providers/AppServiceProvider.php
