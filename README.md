# Farm Kingdom Online (PHP Prototype)

Bu sürüm, önceki statik iskeleti geliştirerek **çalışan bir temel oyun prototipi** haline getirildi.

## Neler aktif?

- Landing page (`index.php`) artık duyuru ve blog verilerini veritabanından çekiyor.
- Kayıt / giriş / çıkış akışı çalışıyor (`register.php`, `login.php`, `logout.php`).
- Oturum bazlı kullanıcı sistemi var; köy (`village.php`) ve profil (`profile.php`) giriş gerektiriyor.
- Köy sayfasında tarla/ahır/kovan verileri kullanıcıya göre SQLite'tan okunuyor.
- Admin paneli (`admin/index.php`) artık sadece admin kullanıcıya açık.
- İlk kurulumda SQLite otomatik oluşur ve örnek veriler seed edilir.

## Kurulum ve Çalıştırma

```bash
php -S 0.0.0.0:8000
```

Tarayıcıdan:
- `http://localhost:8000`

## Demo hesaplar

- Admin: `admin@farm.test` / `Admin1234!`
- Oyuncu: `oyuncu1@farm.test` / `Player1234!`

## Sonraki Faz

1. Gerçek oyun ekonomisi servisleri (hasat, otomatik toplama, seviye/XP hesapları)
2. Ödeme sağlayıcı entegrasyonları + güvenli webhook doğrulama
3. Klan savaş motoru (zamanlanmış görev + ödül dağıtımı)
4. Sohbeti polling yerine WebSocket/SSE ile gerçek zamanlı hale getirme
5. Admin CRUD ekranlarını modüler olarak tamamlayıp tüm ayarları veritabanına taşıma
