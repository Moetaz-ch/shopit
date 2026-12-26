<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Governorate;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        if (! User::exists()) User::create(
            [
                'email' => 'admin@shopit.local',
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Store settings
        $defaults = [
            'store_name_ar' => 'Shopit',
            'store_name_fr' => 'Shopit',
            'store_name_en' => 'Shopit',
            'primary_color' => '#14325c',
            'accent_color' => '#ffc43d',
            'navbar_color' => '#14325c',
            'phone' => '+216 20 000 000',
            'whatsapp' => '+21620000000',
            'email' => 'contact@shopit.local',
            'address_ar' => 'تونس العاصمة',
            'address_fr' => 'Tunis, Tunisie',
            'address_en' => 'Tunis, Tunisia',
        ];
        foreach ($defaults as $key => $value) {
            if (! Setting::where('key', $key)->exists()) {
                Setting::set($key, $value);
            }
        }

        // Tunisian governorates with sample delivery fees
        $governorates = [
            ['name_ar' => 'تونس', 'name_fr' => 'Tunis', 'name_en' => 'Tunis', 'code' => 'TN', 'delivery_fee' => 5.000],
            ['name_ar' => 'أريانة', 'name_fr' => 'Ariana', 'name_en' => 'Ariana', 'code' => 'AR', 'delivery_fee' => 6.000],
            ['name_ar' => 'بن عروس', 'name_fr' => 'Ben Arous', 'name_en' => 'Ben Arous', 'code' => 'BA', 'delivery_fee' => 6.000],
            ['name_ar' => 'منوبة', 'name_fr' => 'Manouba', 'name_en' => 'Manouba', 'code' => 'MN', 'delivery_fee' => 6.000],
            ['name_ar' => 'نابل', 'name_fr' => 'Nabeul', 'name_en' => 'Nabeul', 'code' => 'NB', 'delivery_fee' => 8.000],
            ['name_ar' => 'زغوان', 'name_fr' => 'Zaghouan', 'name_en' => 'Zaghouan', 'code' => 'ZG', 'delivery_fee' => 8.000],
            ['name_ar' => 'بنزرت', 'name_fr' => 'Bizerte', 'name_en' => 'Bizerte', 'code' => 'BZ', 'delivery_fee' => 9.000],
            ['name_ar' => 'باجة', 'name_fr' => 'Béja', 'name_en' => 'Beja', 'code' => 'BJ', 'delivery_fee' => 10.000],
            ['name_ar' => 'جندوبة', 'name_fr' => 'Jendouba', 'name_en' => 'Jendouba', 'code' => 'JD', 'delivery_fee' => 12.000],
            ['name_ar' => 'الكاف', 'name_fr' => 'Le Kef', 'name_en' => 'Kef', 'code' => 'KF', 'delivery_fee' => 12.000],
            ['name_ar' => 'سليانة', 'name_fr' => 'Siliana', 'name_en' => 'Siliana', 'code' => 'SL', 'delivery_fee' => 11.000],
            ['name_ar' => 'القيروان', 'name_fr' => 'Kairouan', 'name_en' => 'Kairouan', 'code' => 'KR', 'delivery_fee' => 10.000],
            ['name_ar' => 'القصرين', 'name_fr' => 'Kasserine', 'name_en' => 'Kasserine', 'code' => 'KS', 'delivery_fee' => 12.000],
            ['name_ar' => 'سيدي بوزيد', 'name_fr' => 'Sidi Bouzid', 'name_en' => 'Sidi Bouzid', 'code' => 'SB', 'delivery_fee' => 12.000],
            ['name_ar' => 'سوسة', 'name_fr' => 'Sousse', 'name_en' => 'Sousse', 'code' => 'SS', 'delivery_fee' => 8.000],
            ['name_ar' => 'المنستير', 'name_fr' => 'Monastir', 'name_en' => 'Monastir', 'code' => 'MS', 'delivery_fee' => 8.000],
            ['name_ar' => 'المهدية', 'name_fr' => 'Mahdia', 'name_en' => 'Mahdia', 'code' => 'MH', 'delivery_fee' => 9.000],
            ['name_ar' => 'صفاقس', 'name_fr' => 'Sfax', 'name_en' => 'Sfax', 'code' => 'SF', 'delivery_fee' => 9.000],
            ['name_ar' => 'قابس', 'name_fr' => 'Gabès', 'name_en' => 'Gabes', 'code' => 'GB', 'delivery_fee' => 12.000],
            ['name_ar' => 'مدنين', 'name_fr' => 'Médenine', 'name_en' => 'Medenine', 'code' => 'MD', 'delivery_fee' => 14.000],
            ['name_ar' => 'تطاوين', 'name_fr' => 'Tataouine', 'name_en' => 'Tataouine', 'code' => 'TT', 'delivery_fee' => 15.000],
            ['name_ar' => 'قفصة', 'name_fr' => 'Gafsa', 'name_en' => 'Gafsa', 'code' => 'GF', 'delivery_fee' => 12.000],
            ['name_ar' => 'توزر', 'name_fr' => 'Tozeur', 'name_en' => 'Tozeur', 'code' => 'TZ', 'delivery_fee' => 14.000],
            ['name_ar' => 'قبلي', 'name_fr' => 'Kébili', 'name_en' => 'Kebili', 'code' => 'KB', 'delivery_fee' => 14.000],
        ];

        foreach ($governorates as $g) {
            Governorate::updateOrCreate(['code' => $g['code']], $g + ['is_active' => true, 'estimated_days' => 3]);
        }

        // Demo categories
        $catElectronics = Category::updateOrCreate(
            ['slug' => 'electronique'],
            [
                'name_ar' => 'إلكترونيات',
                'name_fr' => 'Électronique',
                'name_en' => 'Electronics',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $catFashion = Category::updateOrCreate(
            ['slug' => 'mode'],
            [
                'name_ar' => 'موضة',
                'name_fr' => 'Mode',
                'name_en' => 'Fashion',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        // Demo products
        Product::updateOrCreate(
            ['sku' => 'DEMO-001'],
            [
                'name_ar' => 'هاتف ذكي تجريبي',
                'name_fr' => 'Smartphone Démo',
                'name_en' => 'Demo Smartphone',
                'slug' => 'smartphone-demo',
                'short_description_ar' => 'هاتف ذكي عالي الجودة للعرض',
                'short_description_fr' => 'Smartphone de démonstration haute qualité',
                'short_description_en' => 'High quality demo smartphone',
                'description_ar' => 'هذا منتج تجريبي. استبدله بمنتجاتك الحقيقية.',
                'description_fr' => 'Ceci est un produit de démonstration. Remplacez-le par vos vrais produits.',
                'description_en' => 'This is a demo product. Replace it with your real products.',
                'category_id' => $catElectronics->id,
                'price' => 899.000,
                'compare_price' => 1099.000,
                'stock' => 25,
                'track_stock' => true,
                'is_active' => true,
                'is_featured' => true,
            ]
        );

        Product::updateOrCreate(
            ['sku' => 'DEMO-002'],
            [
                'name_ar' => 'قميص قطني',
                'name_fr' => 'Chemise en coton',
                'name_en' => 'Cotton Shirt',
                'slug' => 'chemise-coton',
                'short_description_fr' => 'Chemise confortable 100% coton',
                'short_description_ar' => 'قميص مريح 100٪ قطن',
                'short_description_en' => 'Comfortable 100% cotton shirt',
                'category_id' => $catFashion->id,
                'price' => 49.900,
                'stock' => 100,
                'track_stock' => true,
                'is_active' => true,
                'is_featured' => true,
            ]
        );

        // Demo content so a fresh copy looks complete
        $brands = [];
        foreach (['Medina', 'Carthage', 'Sahel'] as $i => $name) {
            $brands[] = \App\Models\Brand::firstOrCreate(['slug' => strtolower($name)], ['name' => $name, 'sort_order' => $i]);
        }
        foreach ([
            ['DEMO-003', 'سماعات لاسلكية', 'Écouteurs sans fil', 'Wireless earbuds', $catElectronics, 0, 79.000, 99.000, 40],
            ['DEMO-004', 'ساعة ذكية', 'Montre connectée', 'Smart watch', $catElectronics, 1, 149.000, null, 12],
            ['DEMO-005', 'شاحن محمول', 'Batterie externe', 'Power bank', $catElectronics, 0, 59.000, null, 3],
            ['DEMO-006', 'حقيبة يد', 'Sac à main', 'Handbag', $catFashion, 2, 95.000, 120.000, 18],
            ['DEMO-007', 'حذاء رياضي', 'Baskets', 'Sneakers', $catFashion, 1, 135.000, null, 22],
            ['DEMO-008', 'شال صيفي', 'Foulard d’été', 'Summer scarf', $catFashion, 2, 29.500, null, 0],
        ] as [$sku, $ar, $fr, $en, $cat, $b, $price, $old, $stock]) {
            Product::firstOrCreate(['sku' => $sku], [
                'name_ar' => $ar, 'name_fr' => $fr, 'name_en' => $en, 'category_id' => $cat->id,
                'brand_id' => $brands[$b]->id, 'price' => $price, 'compare_price' => $old, 'stock' => $stock,
                'is_featured' => (bool) $old,
            ]);
        }
        foreach ([
            ['كل ما تحتاجه، يصل إلى بابك', 'Tout ce qu’il vous faut, livré chez vous', 'What you need, at your door', 'الدفع عند الاستلام في كل الولايات', 'Paiement à la livraison partout en Tunisie', 'Cash on delivery across Tunisia', '/products'],
            ['تخفيضات الأسبوع', 'Les promotions de la semaine', 'This week’s deals', 'أسعار مخفّضة على منتجات مختارة', 'Prix réduits sur une sélection', 'Lower prices on selected items', '/products?sale=1'],
            ['وصل حديثاً', 'Fraîchement arrivés', 'Just landed', 'اكتشف آخر المنتجات', 'Découvrez les derniers produits', 'See the latest products', '/products'],
        ] as $i => [$ta, $tf, $te, $sa, $sf, $se, $link]) {
            \App\Models\Slide::firstOrCreate(['sort_order' => $i], ['title_ar' => $ta, 'title_fr' => $tf, 'title_en' => $te,
                'subtitle_ar' => $sa, 'subtitle_fr' => $sf, 'subtitle_en' => $se, 'link' => $link]);
        }
        \App\Models\Page::firstOrCreate(['slug' => 'livraison'], [
            'title_ar' => 'التوصيل والدفع', 'title_fr' => 'Livraison et paiement', 'title_en' => 'Delivery and payment',
            'body_ar' => 'نتصل بك لتأكيد الطلب، والدفع عند الاستلام.',
            'body_fr' => 'Nous vous appelons pour confirmer la commande. Vous payez à la réception.',
            'body_en' => 'We call you to confirm the order. You pay on delivery.',
        ]);

        $this->command->info('Seed completed. A new database gets admin@shopit.local / password (change it now).');
    }
}
