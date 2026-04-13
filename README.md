# Laravel Cambodia Geography Seeder

[![Latest Version on Packagist](https://img.shields.io/packagist/v/phumtech/laravel-cambodia-seeder.svg?style=flat-square)](https://packagist.org/packages/phumtech/laravel-cambodia-seeder)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/phumtech/laravel-cambodia-seeder/lint.yml?branch=main&style=flat-square&label=tests)](https://github.com/phumtech/laravel-cambodia-seeder/actions)
[![Total Downloads](https://img.shields.io/packagist/dt/phumtech/laravel-cambodia-seeder.svg?style=flat-square)](https://packagist.org/packages/phumtech/laravel-cambodia-seeder)
[![License](https://img.shields.io/packagist/l/phumtech/laravel-cambodia-seeder.svg?style=flat-square)](https://github.com/phumtech/laravel-cambodia-seeder/blob/main/LICENSE)
[![PHP Version Require](https://img.shields.io/packagist/php-v/phumtech/laravel-cambodia-seeder.svg?style=flat-square&color=blue)](https://packagist.org/packages/phumtech/laravel-cambodia-seeder)

A comprehensive, production-ready Laravel package providing a complete database of Cambodian geography. This include migrations, seeders, and fully-mapped Eloquent Models for Provinces, Districts, and Communes. Perfect for KYC, address forms, and localized applications in Cambodia.

---

## 🗺️ Coverage Data

This package provides the most up-to-date administrative divisions of Cambodia:

- **25 Provinces** (including Phnom Penh Municipality)
- **210 Districts** (Srok/Krong/Khan)
- **1,652 Communes** (Khum/Sangkat)
- **Bilingual Support**: All data includes names in both **English** and **Khmer**.

---

## 🚀 Installation

Install the package via Composer:

```bash
composer require phumtech/laravel-cambodia-seeder
```

The package supports PHP **7.3, 7.4, 8.0, 8.1, 8.2, 8.3, 8.4, and 8.5**.

The package will automatically register its service provider.

---

## 🛠️ Setup & Seeding

### 1. Run Migrations
Create the `provinces`, `districts`, and `communes` tables:

```bash
php artisan migrate
```

### 2. Seed the Database
Populate the tables with the Cambodian geography data:

```bash
php artisan cambodia:seed
```

---

## 📖 Usage

This package provides ready-to-use Eloquent Models with pre-defined relationships.

### The Models
- `Phumtech\CambodiaSeeder\Models\Province`
- `Phumtech\CambodiaSeeder\Models\District`
- `Phumtech\CambodiaSeeder\Models\Commune`

### Example: Fetching Geography Data
```php
use Phumtech\CambodiaSeeder\Models\Province;

// Get all provinces with their districts and communes
$provinces = Province::with('districts.communes')->get();

// Find a specific province by English name
$siemReap = Province::where('name_en', 'Siemreap')->first();

echo "Province: " . $siemReap->name_kh; // សៀមរាប

foreach ($siemReap->districts as $district) {
    echo "District: " . $district->name_en;
}
```

---

## ⚙️ Customization

If you need to modify the raw datasets before seeding, you can publish the CSV files:

```bash
php artisan vendor:publish --tag=cambodia-data
```

The CSV data will be available in your application's `database/data/cambodia` directory. Running the seed command will prioritize these local files if they exist.

---

## 🤝 Contributing

Contributions are welcome! Please see [CONTRIBUTING.md](CONTRIBUTING.md) for details.

## 🛡️ Security

If you discover any security-related issues, please email chheanlymeng.dev@gmail.com instead of using the issue tracker.

## 📜 License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

---

### SEO Keywords
Cambodia geography, Laravel provinces seeder, Cambodia districts database, Khmer address database, Cambodia administrative divisions, Phumtech, Laravel Cambodia geography, Cambodia cities list.
