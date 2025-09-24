# 3D & AR Viewer - Laravel Application

Aplikasi web Laravel untuk menampilkan model 3D dengan dukungan AR (Augmented Reality) yang dapat dijalankan di shared hosting dengan konfigurasi yang tepat.

## 🚀 Fitur

- **Laravel Framework**: Dibangun dengan Laravel untuk struktur yang proper
- **Model Viewer**: Menggunakan `<model-viewer>` untuk tampilan 3D dan AR
- **Three.js Alternative**: Versi alternatif menggunakan Three.js untuk fleksibilitas lebih
- **Galeri Model**: Halaman galeri untuk browsing koleksi model 3D
- **Responsive**: Otomatis deteksi mobile vs desktop
- **AR Support**: Mode AR untuk mobile, mode 3D untuk desktop
- **Blade Templates**: Menggunakan Blade untuk templating yang efisien
- **Cross Platform**: Bekerja di semua browser modern

## 📁 Struktur File Laravel

```
├── app/
│   └── Http/
│       └── Controllers/
│           ├── HomeController.php      # Controller untuk halaman utama
│           ├── GalleryController.php   # Controller untuk galeri
│           └── ViewerController.php    # Controller untuk viewer
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php          # Layout utama
│       ├── home.blade.php             # Halaman utama
│       ├── gallery.blade.php          # Halaman galeri
│       ├── viewer.blade.php           # Model viewer
│       └── three-viewer.blade.php     # Three.js viewer
├── routes/
│   └── web.php                        # Routes aplikasi
├── public/
│   ├── assets/                        # Folder untuk file 3D
│   │   ├── baju.glb                  # Model 3D (GLB format)
│   │   ├── models.json               # Data model untuk galeri
│   │   └── README.md                 # Panduan assets
│   └── css/
│       └── style.css                 # Styling dengan Tailwind CSS
└── README.md                         # File ini
```

## 🛠️ Instalasi

### 1. Persiapan Laravel
```bash
# Install dependencies Laravel
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 2. Konfigurasi Database
Edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=myarfix
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Persiapan File Model 3D
- Siapkan file model 3D dalam format GLB
- Letakkan file model di folder `public/assets/` dengan nama `baju.glb`

### 4. Upload ke Shared Hosting
1. Upload semua file ke folder web root hosting
2. Pastikan folder `public/` adalah document root
3. Set permission yang tepat (755 untuk folder, 644 untuk file)
4. Konfigurasi web server untuk Laravel

### 5. Test Aplikasi
- **Halaman Utama**: `https://yourdomain.com/`
- **Galeri Model**: `https://yourdomain.com/gallery`
- **Model Viewer**: `https://yourdomain.com/viewer`
- **Three.js Viewer**: `https://yourdomain.com/three-viewer`

## 📱 Cara Penggunaan

### Galeri (`/gallery`)
- **Browse**: Jelajahi koleksi model 3D dalam grid layout
- **Search**: Gunakan search bar untuk mencari model
- **Filter**: Filter berdasarkan kategori (Fashion, Furniture, Electronics, Art)
- **View**: Klik "Lihat dalam 3D" untuk membuka model di viewer

### Model Viewer (`/viewer`)
- **Desktop**: AR mode dinonaktifkan, fokus pada 3D viewing
- **Mobile**: AR mode aktif dengan WebXR, Scene Viewer, Quick Look
- **Kontrol**: Rotasi, zoom, pan dengan touch/mouse

### Three.js Viewer (`/three-viewer`)
- **Advanced**: Kontrol 3D yang lebih detail
- **Lighting**: Pencahayaan yang dapat disesuaikan
- **Performance**: Optimasi untuk model kompleks

### Kontrol Umum
- **Rotasi**: Klik dan drag mouse/touch
- **Zoom**: Scroll mouse wheel / pinch gesture
- **Pan**: Klik kanan dan drag / two-finger drag
- **Reset**: Double click untuk reset view

## 🔧 Konfigurasi

### Mengganti Model 3D
1. Ganti file `public/assets/baju.glb` dengan model Anda
2. Update data model di `GalleryController.php`

### Menambahkan Model Baru
Edit file `app/Http/Controllers/GalleryController.php`:

```php
private function getModelsData()
{
    return [
        // ... model existing ...
        [
            'id' => 9,
            'title' => 'Model Baru',
            'description' => 'Deskripsi model',
            'category' => 'fashion',
            'tags' => ['tag1', 'tag2'],
            'model_path' => 'assets/model-baru.glb',
            'preview_icon' => '🎮',
            'ar_enabled' => true,
            'file_size' => '3.2 MB',
            'polygons' => '20K',
            'textures' => '5'
        ]
    ];
}
```

### Styling
Edit file `public/css/style.css` untuk mengubah tampilan:
- Background color
- Button styling
- Loading animation
- Responsive breakpoints

## 🌐 Browser Support

### Model Viewer
- Chrome 67+
- Firefox 63+
- Safari 11.1+
- Edge 79+

### Three.js
- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

### AR Support
- **WebXR**: Chrome Android, Edge
- **Scene Viewer**: Android Chrome
- **Quick Look**: iOS Safari

## 📋 Requirements

### Server
- PHP 8.0+
- Laravel 10+
- MySQL 5.7+ atau MariaDB 10.2+
- Web server (Apache/Nginx)

### Client
- Browser modern dengan WebGL support
- JavaScript enabled
- Internet connection untuk CDN resources

## 🐛 Troubleshooting

### Model Tidak Muncul
1. Check console browser untuk error
2. Pastikan file GLB ada di `public/assets/`
3. Check ukuran file (max 10MB recommended)
4. Pastikan format file adalah GLB

### AR Tidak Bekerja
1. Pastikan menggunakan HTTPS
2. Check browser support untuk WebXR
3. Pastikan device mendukung AR
4. Test di device fisik (bukan emulator)

### Laravel Issues
1. Check `.env` configuration
2. Run `php artisan config:clear`
3. Check file permissions
4. Verify web server configuration

### Performance Issues
1. Reduce polygon count
2. Compress textures
3. Gunakan format GLB (lebih efisien)
4. Check file size

## 📚 Laravel Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Generate optimized autoloader
composer dump-autoload -o

# Run development server
php artisan serve
```

## 📚 Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Model Viewer Documentation](https://modelviewer.dev/)
- [Three.js Documentation](https://threejs.org/docs/)
- [GLB Format Specification](https://github.com/KhronosGroup/glTF)
- [WebXR Specification](https://immersive-web.github.io/webxr/)

## 📄 License

Project ini menggunakan library open source:
- Laravel: MIT
- Model Viewer: Apache 2.0
- Three.js: MIT
- Tailwind CSS: MIT

## 🤝 Contributing

1. Fork repository
2. Buat feature branch
3. Commit changes
4. Push ke branch
5. Buat Pull Request

## 📞 Support

Jika mengalami masalah:
1. Check troubleshooting section
2. Check console browser untuk error
3. Pastikan semua file sudah ter-upload dengan benar
4. Test di browser dan device yang berbeda
5. Check Laravel logs di `storage/logs/`

---

**Happy Coding with Laravel! 🎮✨**