// Netlify Function: Map Locations API for INOTEKDA Kotabaru
// Provides geolocation coordinates and metadata for approved regional innovations

const INOVASI_LOCATIONS = [
  {
    nama_inovasi: "SILAYAR (Sistem Informasi Layanan Aspirasi Rakyat)",
    slug: "silayar-layanan-aspirasi-rakyat",
    latitude: -3.2356,
    longitude: 116.2289,
    cover_image_url: "/images/placeholder-inovasi.webp",
    nama_opd: "Dinas Komunikasi dan Informatika",
    jenis: "Digital",
    tahapan: "Penerapan",
    inisiator: "Diskominfo Kotabaru",
    is_featured: true,
    url: "#galeri-inovasi"
  },
  {
    nama_inovasi: "SIPENDEKAR (Sistem Pelayanan Pendidikan Karakter)",
    slug: "sipendekar-pendidikan-karakter",
    latitude: -3.2189,
    longitude: 116.2154,
    cover_image_url: "/images/placeholder-inovasi.webp",
    nama_opd: "Dinas Pendidikan dan Kebudayaan",
    jenis: "Digital",
    tahapan: "Penerapan",
    inisiator: "Disdikbud Kotabaru",
    is_featured: true,
    url: "#galeri-inovasi"
  },
  {
    nama_inovasi: "Posyandu Digital Terintegrasi Kotabaru",
    slug: "posyandu-digital-terintegrasi",
    latitude: -3.2450,
    longitude: 116.2390,
    cover_image_url: "/images/placeholder-inovasi.webp",
    nama_opd: "Dinas Kesehatan",
    jenis: "Digital",
    tahapan: "Uji Coba",
    inisiator: "Dinkes Kotabaru",
    is_featured: false,
    url: "#galeri-inovasi"
  },
  {
    nama_inovasi: "Bank Sampah Mandiri Pesisir Pulau Laut",
    slug: "bank-sampah-mandiri-pesisir",
    latitude: -3.2670,
    longitude: 116.2510,
    cover_image_url: "/images/placeholder-inovasi.webp",
    nama_opd: "Dinas Lingkungan Hidup",
    jenis: "Non Digital",
    tahapan: "Penerapan",
    inisiator: "Komunitas Lingkungan Pesisir",
    is_featured: false,
    url: "#galeri-inovasi"
  },
  {
    nama_inovasi: "E-Retribusi Pasar Kemakmuran Kotabaru",
    slug: "e-retribusi-pasar-kemakmuran",
    latitude: -3.2310,
    longitude: 116.2260,
    cover_image_url: "/images/placeholder-inovasi.webp",
    nama_opd: "Dinas Koperasi, Perindustrian dan Perdagangan",
    jenis: "Digital",
    tahapan: "Penerapan",
    inisiator: "Diskoperindag Kotabaru",
    is_featured: true,
    url: "#galeri-inovasi"
  },
  {
    nama_inovasi: "Budidaya Kepiting Bakau Ramah Lingkungan",
    slug: "budidaya-kepiting-bakau-ramah-lingkungan",
    latitude: -3.1950,
    longitude: 116.1820,
    cover_image_url: "/images/placeholder-inovasi.webp",
    nama_opd: "Dinas Perikanan",
    jenis: "Non Digital",
    tahapan: "Penerapan",
    inisiator: "Kelompok Nelayan Kotabaru",
    is_featured: false,
    url: "#galeri-inovasi"
  },
  {
    nama_inovasi: "Si Cantik (Sistem Informasi Cepat Tanggap Ibu dan Anak)",
    slug: "si-cantik-tanggap-ibu-anak",
    latitude: -3.2380,
    longitude: 116.2190,
    cover_image_url: "/images/placeholder-inovasi.webp",
    nama_opd: "Dinas Kesehatan",
    jenis: "Digital",
    tahapan: "Penerapan",
    inisiator: "UPTD Puskesmas Kotabaru",
    is_featured: false,
    url: "#galeri-inovasi"
  },
  {
    nama_inovasi: "Pemanfaatan Energi Surya untuk Pengeringan Ikan Asin",
    slug: "energi-surya-pengeringan-ikan-asin",
    latitude: -3.2720,
    longitude: 116.2420,
    cover_image_url: "/images/placeholder-inovasi.webp",
    nama_opd: "Bapperida Kabupaten Kotabaru",
    jenis: "Non Digital",
    tahapan: "Uji Coba",
    inisiator: "Tim Riset Bapperida",
    is_featured: false,
    url: "#galeri-inovasi"
  }
];

export default async (req, context) => {
  return new Response(JSON.stringify(INOVASI_LOCATIONS), {
    status: 200,
    headers: {
      "Content-Type": "application/json; charset=utf-8",
      "Access-Control-Allow-Origin": "*",
      "Access-Control-Allow-Methods": "GET, OPTIONS",
      "Cache-Control": "public, max-age=900, stale-while-revalidate=3600"
    }
  });
};
