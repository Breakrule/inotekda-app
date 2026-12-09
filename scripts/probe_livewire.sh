#!/usr/bin/env bash
# Temporary diagnostic probe: verify whether Livewire/Alpine JS is actually loaded.
set -u
BASE="http://localhost:8003"

probe() {
  local label="$1"; local url="$2"; local out="/tmp/probe_$(echo "$label" | tr -c 'a-zA-Z0-9' '_').html"
  local code
  code=$(curl -s -o "$out" -w '%{http_code}' "$BASE$url")
  echo "=================================================="
  echo "PAGE: $label  ($url)  HTTP $code  bytes=$(wc -c < "$out")"
  echo "  livewire.js script tag : $(grep -o 'livewire\.js' "$out" | wc -l)"
  echo "  livewireScriptConfig   : $(grep -o 'livewireScriptConfig' "$out" | wc -l)"
  echo "  wire:id components     : $(grep -o 'wire:id' "$out" | wc -l)"
  echo "  x-cloak occurrences    : $(grep -o 'x-cloak' "$out" | wc -l)"
  echo "  Alpine.start()         : $(grep -o 'Alpine\.start()' "$out" | wc -l)"
  echo "  --- all <script src> ---"
  grep -o '<script[^>]*src="[^"]*"' "$out" | sed 's/^/    /'
}

probe "public-portal-home" "/"
probe "galeri"             "/galeri-inovasi"
probe "login"              "/login"
