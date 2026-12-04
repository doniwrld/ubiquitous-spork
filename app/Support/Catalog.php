<?php

namespace App\Support;

class Catalog
{
    /**
     * Gambar yang boleh dipilih untuk produk baru. Tanpa upload.
     *
     * @var array<int, string>
     */
    public const IMAGES = [
        'images/products/kopi-arabika.jpg',
        'images/products/madu-hutan.jpg',
        'images/products/teh-melati.jpg',
        'images/products/keripik-tempe.jpg',
        'images/products/gula-aren.jpg',
        'images/products/sambal-roa.jpg',
    ];

    /**
     * @return array<int, array{slug: string, label: string}>
     */
    public static function categories(): array
    {
        return [
            ['slug' => 'semua', 'label' => 'Semua'],
            ['slug' => 'minuman', 'label' => 'Minuman'],
            ['slug' => 'makanan', 'label' => 'Makanan'],
            ['slug' => 'bumbu', 'label' => 'Bumbu'],
            ['slug' => 'camilan', 'label' => 'Camilan'],
        ];
    }

    /**
     * Katalog yang tampil di etalase: bawaan + buatan admin,
     * dikurangi yang dihapus, ditambah ubahan admin dari sesi ini.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function products(): array
    {
        $removed = session('catalog_removed', []);
        $changes = session('catalog_changes', []);
        $added = session('catalog_added', []);

        if (! is_array($removed)) {
            $removed = [];
        }

        if (! is_array($changes)) {
            $changes = [];
        }

        if (! is_array($added)) {
            $added = [];
        }

        $out = [];

        foreach (self::bases() as $product) {
            if (in_array($product['slug'], $removed, true)) {
                continue;
            }

            if (isset($changes[$product['slug']]) && is_array($changes[$product['slug']])) {
                $product = array_merge($product, $changes[$product['slug']]);
            }

            $out[] = $product;
        }

        foreach ($added as $product) {
            if (! is_array($product) || ! isset($product['slug'])) {
                continue;
            }

            if (in_array($product['slug'], $removed, true)) {
                continue;
            }

            $out[] = $product;
        }

        return $out;
    }

    /**
     * @param  array{name: string, price: int, stock: int, category: string, umkm: string, city: string, description: string, image: string, featured: bool}  $data
     * @return array<string, mixed>
     */
    public static function create(array $data): array
    {
        $slug = self::uniqueSlug($data['name']);
        $product = [
            'slug' => $slug,
            'name' => $data['name'],
            'price' => (int) $data['price'],
            'rating' => 5.0,
            'reviews' => 0,
            'sold' => 0,
            'category' => $data['category'],
            'umkm' => $data['umkm'],
            'city' => $data['city'],
            'stock' => (int) $data['stock'],
            'image' => $data['image'],
            'featured' => (bool) $data['featured'],
            'description' => $data['description'],
            'review_name' => 'Belum ada ulasan',
            'review_text' => 'Jadilah pembeli pertama yang mengulas produk ini.',
        ];

        $added = session('catalog_added', []);

        if (! is_array($added)) {
            $added = [];
        }

        $added[] = $product;
        session(['catalog_added' => $added]);

        return $product;
    }

    /**
     * @param  array{name: string, price: int, stock: int, category: string, umkm: string, city: string, description: string, image: string, featured: bool}  $data
     */
    public static function update(string $slug, array $data): bool
    {
        if (self::find($slug) === null) {
            return false;
        }

        $added = session('catalog_added', []);

        if (! is_array($added)) {
            $added = [];
        }

        foreach ($added as $index => $product) {
            if (is_array($product) && ($product['slug'] ?? null) === $slug) {
                $added[$index] = array_merge($product, [
                    'name' => $data['name'],
                    'price' => (int) $data['price'],
                    'category' => $data['category'],
                    'umkm' => $data['umkm'],
                    'city' => $data['city'],
                    'stock' => (int) $data['stock'],
                    'image' => $data['image'],
                    'featured' => (bool) $data['featured'],
                    'description' => $data['description'],
                ]);
                session(['catalog_added' => $added]);

                return true;
            }
        }

        $changes = session('catalog_changes', []);

        if (! is_array($changes)) {
            $changes = [];
        }

        $changes[$slug] = [
            'name' => $data['name'],
            'price' => (int) $data['price'],
            'category' => $data['category'],
            'umkm' => $data['umkm'],
            'city' => $data['city'],
            'stock' => (int) $data['stock'],
            'image' => $data['image'],
            'featured' => (bool) $data['featured'],
            'description' => $data['description'],
        ];
        session(['catalog_changes' => $changes]);

        return true;
    }

    public static function setStock(string $slug, int $stock): bool
    {
        if (self::find($slug) === null) {
            return false;
        }

        $stock = max(0, min(999, $stock));
        $added = session('catalog_added', []);

        if (! is_array($added)) {
            $added = [];
        }

        foreach ($added as $index => $product) {
            if (is_array($product) && ($product['slug'] ?? null) === $slug) {
                $added[$index]['stock'] = $stock;
                session(['catalog_added' => $added]);

                return true;
            }
        }

        $changes = session('catalog_changes', []);

        if (! is_array($changes)) {
            $changes = [];
        }

        $current = is_array($changes[$slug] ?? null) ? $changes[$slug] : [];
        $current['stock'] = $stock;
        $changes[$slug] = $current;
        session(['catalog_changes' => $changes]);

        return true;
    }

    public static function remove(string $slug): bool
    {
        if (self::find($slug) === null) {
            return false;
        }

        $removed = session('catalog_removed', []);

        if (! is_array($removed)) {
            $removed = [];
        }

        if (! in_array($slug, $removed, true)) {
            $removed[] = $slug;
        }

        session(['catalog_removed' => $removed]);

        return true;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function bases(): array
    {
        return [
            [
                'slug' => 'kopi-arabika-250g',
                'name' => 'Kopi Arabika 250g',
                'price' => 48000,
                'rating' => 4.9,
                'reviews' => 128,
                'sold' => 210,
                'category' => 'minuman',
                'umkm' => 'UMKM Kopi Lereng Merapi',
                'city' => 'Sleman, DI Yogyakarta',
                'stock' => 34,
                'image' => 'images/products/kopi-arabika.jpg',
                'featured' => true,
                'description' => 'Biji kopi arabika pilihan dari lereng Merapi, disangrai medium sehingga rasanya seimbang dengan aroma cokelat dan karamel. Cocok untuk V60, tubruk, maupun espresso.',
                'review_name' => 'Sari',
                'review_text' => 'Aroma cokelatnya jelas, tidak terlalu asam. Saya seduh V60 dan habis satu kemasan dalam seminggu.',
            ],
            [
                'slug' => 'madu-hutan-500ml',
                'name' => 'Madu Hutan 500ml',
                'price' => 95000,
                'rating' => 4.8,
                'reviews' => 74,
                'sold' => 96,
                'category' => 'minuman',
                'umkm' => 'UMKM Madu Rimba Menoreh',
                'city' => 'Kulon Progo, DI Yogyakarta',
                'stock' => 18,
                'image' => 'images/products/madu-hutan.jpg',
                'featured' => true,
                'description' => 'Madu hutan dari lebah liar di pinggir hutan Menoreh. Dipanen musiman, tanpa campuran gula, dan dikemas saat masih kental.',
                'review_name' => 'Andi',
                'review_text' => 'Kental dan wangi. Saya pakai untuk campuran jahe hangat, rasanya tidak enek.',
            ],
            [
                'slug' => 'teh-melati-100g',
                'name' => 'Teh Melati 100g',
                'price' => 22000,
                'rating' => 4.7,
                'reviews' => 61,
                'sold' => 150,
                'category' => 'minuman',
                'umkm' => 'UMKM Kebun Melati Imogiri',
                'city' => 'Bantul, DI Yogyakarta',
                'stock' => 40,
                'image' => 'images/products/teh-melati.jpg',
                'featured' => true,
                'description' => 'Teh hijau beraroma melati dari Imogiri. Daunnya dikeringkan pelan supaya wangi bunga tetap ada saat diseduh.',
                'review_name' => 'Laras',
                'review_text' => 'Wanginya melati terasa dari gelas pertama. Tidak pahit meski diseduh agak lama.',
            ],
            [
                'slug' => 'keripik-tempe',
                'name' => 'Keripik Tempe',
                'price' => 15000,
                'rating' => 4.8,
                'reviews' => 203,
                'sold' => 320,
                'category' => 'camilan',
                'umkm' => 'UMKM Tempe Sari',
                'city' => 'Kota Yogyakarta',
                'stock' => 52,
                'image' => 'images/products/keripik-tempe.jpg',
                'featured' => true,
                'description' => 'Keripik tempe tipis dari perajin tempe Yogyakarta. Digoreng kering sampai renyah, gurih, dan tidak berminyak.',
                'review_name' => 'Dewi',
                'review_text' => 'Renyah dan tidak terlalu asin. Cocok buat teman minum teh sore.',
            ],
            [
                'slug' => 'gula-aren-cetak',
                'name' => 'Gula Aren Cetak',
                'price' => 28000,
                'rating' => 4.8,
                'reviews' => 44,
                'sold' => 88,
                'category' => 'makanan',
                'umkm' => 'UMKM Gula Nglanggeran',
                'city' => 'Gunungkidul, DI Yogyakarta',
                'stock' => 27,
                'image' => 'images/products/gula-aren.jpg',
                'featured' => false,
                'description' => 'Gula aren cetak dari nira kelapa di Nglanggeran. Dipanggang pelan, manisnya legam, cocok untuk kopi tubruk dan kolak.',
                'review_name' => 'Raka',
                'review_text' => 'Manisnya tidak seperti gula pasir. Satu lempeng cukup untuk beberapa gelas kopi.',
            ],
            [
                'slug' => 'sambal-roa-botol',
                'name' => 'Sambal Roa Botol',
                'price' => 35000,
                'rating' => 4.6,
                'reviews' => 39,
                'sold' => 70,
                'category' => 'bumbu',
                'umkm' => 'UMKM Dapur Roa',
                'city' => 'Kota Yogyakarta',
                'stock' => 22,
                'image' => 'images/products/sambal-roa.jpg',
                'featured' => false,
                'description' => 'Sambal roa pedas gurih dalam botol kaca. Siap santap, pas untuk nasi hangat atau teman gorengan.',
                'review_name' => 'Intan',
                'review_text' => 'Pedasnya nendang tapi masih kerasa ikannya. Botolnya awet di kulkas.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function featured(): array
    {
        return array_values(array_filter(self::products(), fn (array $product) => $product['featured']));
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        foreach (self::products() as $product) {
            if ($product['slug'] === $slug) {
                return $product;
            }
        }

        return null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function filter(string $category, string $query): array
    {
        $query = mb_strtolower(trim($query));

        return array_values(array_filter(self::products(), function (array $product) use ($category, $query) {
            $categoryMatches = $category === '' || $category === 'semua' || $product['category'] === $category;
            $haystack = mb_strtolower($product['name'].' '.$product['umkm'].' '.$product['category']);
            $queryMatches = $query === '' || str_contains($haystack, $query);

            return $categoryMatches && $queryMatches;
        }));
    }

    private static function uniqueSlug(string $name): string
    {
        $slug = strtolower(trim($name));

        if (function_exists('transliterator_transliterate')) {
            $slug = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $slug);
        }

        $slug = (string) preg_replace('/[^a-z0-9]+/', '-', (string) $slug);
        $slug = trim($slug, '-');

        if ($slug === '') {
            $slug = 'produk';
        }

        $taken = array_column(array_merge(self::bases(), session('catalog_added', []) ?? []), 'slug');
        $candidate = $slug;
        $counter = 2;

        while (in_array($candidate, $taken, true)) {
            $candidate = $slug.'-'.$counter;
            $counter++;
        }

        return $candidate;
    }

    public static function rupiah(int $amount): string
    {
        $prefix = $amount < 0 ? '-Rp' : 'Rp';

        return $prefix.number_format(abs($amount), 0, ',', '.');
    }
}
