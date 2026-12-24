<?php

/*
|--------------------------------------------------------------------------
| Referensi Wilayah (Provinsi -> Kota/Kabupaten)
|--------------------------------------------------------------------------
|
| Kolom `location` pada tabel job_postings berupa teks bebas
| (contoh: "Keputih, Surabaya"). Daftar ini dipakai untuk mengenali kota &
| provinsi dari teks tersebut, sehingga opsi filter lokasi yang tampil
| hanya berasal dari lowongan yang benar-benar tersimpan di database.
|
| Format: 'slug-provinsi' => ['label' => 'Nama Provinsi', 'kota' => [...]]
|
*/

return [
    'provinsi' => [
        'aceh' => [
            'label' => 'Aceh',
            'kota'  => ['Banda Aceh', 'Lhokseumawe', 'Langsa', 'Sabang', 'Meulaboh', 'Aceh Besar'],
        ],
        'sumatera-utara' => [
            'label' => 'Sumatera Utara',
            'kota'  => ['Medan', 'Binjai', 'Pematangsiantar', 'Tebing Tinggi', 'Sibolga', 'Padangsidimpuan', 'Deli Serdang'],
        ],
        'sumatera-barat' => [
            'label' => 'Sumatera Barat',
            'kota'  => ['Padang', 'Bukittinggi', 'Payakumbuh', 'Solok', 'Padang Panjang', 'Pariaman'],
        ],
        'riau' => [
            'label' => 'Riau',
            'kota'  => ['Pekanbaru', 'Dumai', 'Kampar', 'Siak'],
        ],
        'kepulauan-riau' => [
            'label' => 'Kepulauan Riau',
            'kota'  => ['Batam', 'Tanjungpinang', 'Bintan', 'Karimun'],
        ],
        'jambi' => [
            'label' => 'Jambi',
            'kota'  => ['Jambi', 'Sungai Penuh', 'Muaro Jambi'],
        ],
        'sumatera-selatan' => [
            'label' => 'Sumatera Selatan',
            'kota'  => ['Palembang', 'Prabumulih', 'Lubuklinggau', 'Pagar Alam', 'Ogan Ilir'],
        ],
        'bangka-belitung' => [
            'label' => 'Kepulauan Bangka Belitung',
            'kota'  => ['Pangkalpinang', 'Belitung', 'Bangka'],
        ],
        'bengkulu' => [
            'label' => 'Bengkulu',
            'kota'  => ['Bengkulu', 'Rejang Lebong'],
        ],
        'lampung' => [
            'label' => 'Lampung',
            'kota'  => ['Bandar Lampung', 'Metro', 'Lampung Selatan', 'Pringsewu'],
        ],
        'dki-jakarta' => [
            'label' => 'DKI Jakarta',
            'kota'  => ['Jakarta', 'Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara', 'Kepulauan Seribu'],
        ],
        'banten' => [
            'label' => 'Banten',
            'kota'  => ['Tangerang', 'Tangerang Selatan', 'Serang', 'Cilegon', 'Pandeglang', 'Lebak'],
        ],
        'jawa-barat' => [
            'label' => 'Jawa Barat',
            'kota'  => [
                'Bandung', 'Bandung Barat', 'Cimahi', 'Bekasi', 'Bogor', 'Depok', 'Cirebon', 'Sukabumi', 'Tasikmalaya',
                'Banjar', 'Garut', 'Karawang', 'Purwakarta', 'Subang', 'Sumedang', 'Cianjur', 'Indramayu', 'Majalengka',
                'Kuningan', 'Ciamis', 'Pangandaran',
            ],
        ],
        'jawa-tengah' => [
            'label' => 'Jawa Tengah',
            'kota'  => [
                'Semarang', 'Surakarta', 'Salatiga', 'Magelang', 'Pekalongan', 'Tegal', 'Purwokerto', 'Banyumas',
                'Kudus', 'Jepara', 'Pati', 'Klaten', 'Sukoharjo', 'Boyolali', 'Kendal', 'Demak', 'Cilacap', 'Kebumen',
                'Purworejo', 'Wonosobo', 'Brebes', 'Batang', 'Rembang', 'Blora', 'Grobogan', 'Karanganyar', 'Sragen', 'Wonogiri',
            ],
        ],
        'di-yogyakarta' => [
            'label' => 'DI Yogyakarta',
            'kota'  => ['Yogyakarta', 'Sleman', 'Bantul', 'Kulon Progo', 'Gunungkidul'],
        ],
        'jawa-timur' => [
            'label' => 'Jawa Timur',
            'kota'  => [
                'Surabaya', 'Sidoarjo', 'Gresik', 'Malang', 'Batu', 'Kediri', 'Blitar', 'Madiun', 'Mojokerto', 'Pasuruan',
                'Probolinggo', 'Jember', 'Banyuwangi', 'Lamongan', 'Tuban', 'Bojonegoro', 'Ngawi', 'Ponorogo', 'Trenggalek',
                'Tulungagung', 'Jombang', 'Nganjuk', 'Lumajang', 'Situbondo', 'Bondowoso', 'Bangkalan', 'Sampang',
                'Pamekasan', 'Sumenep', 'Magetan', 'Pacitan',
            ],
        ],
        'bali' => [
            'label' => 'Bali',
            'kota'  => ['Denpasar', 'Badung', 'Gianyar', 'Tabanan', 'Buleleng', 'Singaraja', 'Klungkung', 'Karangasem', 'Jembrana', 'Bangli'],
        ],
        'nusa-tenggara-barat' => [
            'label' => 'Nusa Tenggara Barat',
            'kota'  => ['Mataram', 'Bima', 'Lombok', 'Sumbawa', 'Dompu'],
        ],
        'nusa-tenggara-timur' => [
            'label' => 'Nusa Tenggara Timur',
            'kota'  => ['Kupang', 'Ende', 'Maumere', 'Labuan Bajo', 'Atambua', 'Waingapu'],
        ],
        'kalimantan-barat' => [
            'label' => 'Kalimantan Barat',
            'kota'  => ['Pontianak', 'Singkawang', 'Ketapang', 'Sintang', 'Kubu Raya'],
        ],
        'kalimantan-tengah' => [
            'label' => 'Kalimantan Tengah',
            'kota'  => ['Palangka Raya', 'Sampit', 'Pangkalan Bun', 'Kotawaringin'],
        ],
        'kalimantan-selatan' => [
            'label' => 'Kalimantan Selatan',
            'kota'  => ['Banjarmasin', 'Banjarbaru', 'Martapura', 'Kotabaru', 'Tanah Laut'],
        ],
        'kalimantan-timur' => [
            'label' => 'Kalimantan Timur',
            'kota'  => ['Samarinda', 'Balikpapan', 'Bontang', 'Kutai Kartanegara', 'Penajam Paser Utara', 'Berau'],
        ],
        'kalimantan-utara' => [
            'label' => 'Kalimantan Utara',
            'kota'  => ['Tarakan', 'Tanjung Selor', 'Nunukan', 'Malinau'],
        ],
        'sulawesi-utara' => [
            'label' => 'Sulawesi Utara',
            'kota'  => ['Manado', 'Bitung', 'Tomohon', 'Kotamobagu', 'Minahasa'],
        ],
        'gorontalo' => [
            'label' => 'Gorontalo',
            'kota'  => ['Gorontalo', 'Limboto'],
        ],
        'sulawesi-tengah' => [
            'label' => 'Sulawesi Tengah',
            'kota'  => ['Palu', 'Poso', 'Luwuk', 'Donggala'],
        ],
        'sulawesi-barat' => [
            'label' => 'Sulawesi Barat',
            'kota'  => ['Mamuju', 'Majene', 'Polewali Mandar'],
        ],
        'sulawesi-selatan' => [
            'label' => 'Sulawesi Selatan',
            'kota'  => ['Makassar', 'Parepare', 'Palopo', 'Gowa', 'Maros', 'Bone', 'Bulukumba'],
        ],
        'sulawesi-tenggara' => [
            'label' => 'Sulawesi Tenggara',
            'kota'  => ['Kendari', 'Baubau', 'Kolaka', 'Konawe'],
        ],
        'maluku' => [
            'label' => 'Maluku',
            'kota'  => ['Ambon', 'Tual', 'Masohi'],
        ],
        'maluku-utara' => [
            'label' => 'Maluku Utara',
            'kota'  => ['Ternate', 'Tidore', 'Sofifi', 'Halmahera'],
        ],
        'papua-barat' => [
            'label' => 'Papua Barat',
            'kota'  => ['Manokwari', 'Fakfak', 'Kaimana'],
        ],
        'papua-barat-daya' => [
            'label' => 'Papua Barat Daya',
            'kota'  => ['Sorong', 'Raja Ampat'],
        ],
        'papua' => [
            'label' => 'Papua',
            'kota'  => ['Jayapura', 'Sentani', 'Biak'],
        ],
        'papua-tengah' => [
            'label' => 'Papua Tengah',
            'kota'  => ['Nabire', 'Timika', 'Mimika'],
        ],
        'papua-pegunungan' => [
            'label' => 'Papua Pegunungan',
            'kota'  => ['Wamena', 'Jayawijaya'],
        ],
        'papua-selatan' => [
            'label' => 'Papua Selatan',
            'kota'  => ['Merauke', 'Boven Digoel'],
        ],
    ],
];
