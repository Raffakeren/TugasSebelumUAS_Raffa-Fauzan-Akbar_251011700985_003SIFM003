<?php

/*
|--------------------------------------------------------------------------
| Pesan validasi Bahasa Indonesia
|--------------------------------------------------------------------------
| Locale aplikasi adalah "id", sehingga Laravel mencari file ini.
| Nama field yang tampil di pesan diatur pada bagian "attributes" di bawah.
*/

return [
    'required' => ':attribute wajib diisi.',
    'string'   => ':attribute harus berupa teks.',
    'email'    => 'Format :attribute tidak valid.',
    'integer'  => ':attribute harus berupa angka bulat.',
    'numeric'  => ':attribute harus berupa angka.',
    'date'     => ':attribute bukan tanggal yang valid.',
    'regex'    => 'Format :attribute tidak valid.',
    'unique'   => ':attribute sudah digunakan.',
    'in'       => ':attribute yang dipilih tidak valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'url'      => 'Format :attribute harus berupa URL yang valid.',
    'file'     => ':attribute harus berupa file.',
    'image'    => ':attribute harus berupa gambar (jpeg, png, jpg, atau webp).',
    'mimes'    => ':attribute harus berupa file bertipe: :values.',
    'mimetypes' => ':attribute harus berupa file bertipe: :values.',
    'uploaded' => ':attribute gagal diunggah. Ukuran file kemungkinan melebihi batas server.',

    'min' => [
        'array'   => ':attribute minimal berisi :min item.',
        'file'    => ':attribute minimal berukuran :min KB.',
        'numeric' => ':attribute minimal bernilai :min.',
        'string'  => ':attribute minimal :min karakter.',
    ],

    'max' => [
        'array'   => ':attribute maksimal berisi :max item.',
        'file'    => 'Ukuran :attribute maksimal :max KB.',
        'numeric' => ':attribute maksimal bernilai :max.',
        'string'  => ':attribute maksimal :max karakter.',
    ],

    'between' => [
        'numeric' => ':attribute harus di antara :min dan :max.',
        'file'    => 'Ukuran :attribute harus di antara :min dan :max KB.',
        'string'  => ':attribute harus di antara :min dan :max karakter.',
        'array'   => ':attribute harus memiliki :min sampai :max item.',
    ],

    'custom' => [
        //
    ],

    'attributes' => [
        'name'          => 'Nama',
        'email'         => 'Email',
        'password'      => 'Password',
        'phone'         => 'Nomor telepon',
        'subject'       => 'Subjek',
        'message'       => 'Pesan',
        'title'         => 'Judul',
        'slug'          => 'Slug',
        'excerpt'       => 'Ringkasan',
        'content'       => 'Isi artikel',
        'published_at'  => 'Tanggal publikasi',
        'image'         => 'Gambar',
        'logo'          => 'Logo',
        'description'   => 'Deskripsi',
        'summary'       => 'Ringkasan singkat',
        'features'      => 'Keunggulan produk',
        'category'      => 'Kategori',
        'price'         => 'Harga',
        'grade'         => 'Kondisi (grade)',
        'size'          => 'Ukuran',
        'tagline'       => 'Slogan',
        'vision'        => 'Visi',
        'mission'       => 'Misi',
        'address'       => 'Alamat',
        'whatsapp'      => 'Nomor WhatsApp',
        'hours'         => 'Jam buka',
        'tiktok_handle' => 'Username TikTok',
    ],
];
