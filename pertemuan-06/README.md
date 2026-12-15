# LAB PBO PERTEMUAN 06
## Abstraction dan Polymorphism

**Nama:** [M.ELDY]  
**NIM:** [24.24.031607]  
**Mata Kuliah:** Pemrograman Berorientasi Objek (PBO)  
**Pertemuan:** 06

### 1. Deskripsi Program

Program ini menerapkan konsep Abstraction dan Polymorphism menggunakan PHP 8. Program terdiri dari dua bagian utama, yaitu perhitungan bangun datar dan sistem pengiriman notifikasi.

Pada bagian bangun datar, digunakan abstract class `BangunDatar` sebagai kelas induk yang memiliki method `luas()` dan `keliling()`. Kelas tersebut diturunkan menjadi `Lingkaran`, `Persegi`, `PersegiPanjang`, dan `Segitiga`.

Pada bagian notifikasi, digunakan interface `Notifikasi` yang memiliki method `kirim()`. Interface ini diimplementasikan oleh tiga kelas, yaitu `Email`, `WhatsApp`, dan `SMS`.

### 2. Penerapan Abstraction

Abstraction merupakan konsep OOP yang digunakan untuk menyembunyikan detail implementasi dan menampilkan struktur atau fungsi utama suatu objek.

Dalam program ini, abstract class `BangunDatar` mendefinisikan method `luas()` dan `keliling()` tanpa memberikan implementasi secara langsung. Setiap kelas turunan wajib menyediakan implementasi sesuai karakteristik bangun datar masing-masing.

### 3. Penerapan Interface

Interface merupakan kontrak yang menentukan method yang harus dimiliki oleh kelas yang mengimplementasikannya.

Dalam program ini, interface `Notifikasi` memiliki method `kirim(string $pesan)`. Kelas `Email`, `WhatsApp`, dan `SMS` mengimplementasikan method tersebut dengan cara pengiriman yang berbeda.

### 4. Penerapan Polymorphism

Polymorphism memungkinkan beberapa objek dengan kelas berbeda diperlakukan melalui struktur atau method yang sama.

Pada program ini, fungsi `kirimSemua()` menerima array objek yang mengimplementasikan interface `Notifikasi`. Fungsi tersebut memanggil method `kirim()` tanpa perlu mengetahui jenis objek yang digunakan.

Dengan demikian, satu fungsi dapat digunakan untuk mengirim pesan melalui Email, WhatsApp, dan SMS.

Polymorphism juga diterapkan pada objek bangun datar melalui pemanggilan method `luas()` dan `keliling()` pada setiap objek turunan `BangunDatar`.

### 5. Perbedaan Abstract Class dan Interface

**Abstract Class:**
- Digunakan ketika beberapa kelas memiliki hubungan pewarisan.
- Dapat memiliki property, constructor, dan method dengan implementasi.
- Dapat memiliki method abstract yang wajib diimplementasikan kelas turunan.
- Cocok digunakan untuk membangun struktur dasar kelas.

**Interface:**
- Digunakan untuk menentukan kontrak atau kemampuan yang harus dimiliki suatu kelas.
- Mendefinisikan method yang wajib diimplementasikan.
- Satu kelas dapat mengimplementasikan lebih dari satu interface.
- Cocok digunakan ketika beberapa kelas berbeda perlu memiliki perilaku yang sama.

### 6. Kapan Menggunakan Abstract Class dan Interface?

Abstract class lebih tepat digunakan ketika beberapa kelas memiliki hubungan yang erat dan membutuhkan struktur dasar serta perilaku bersama.

Interface lebih tepat digunakan ketika beberapa kelas yang berbeda membutuhkan kontrak method yang sama, tetapi tidak harus memiliki hubungan pewarisan.

Pada program ini, `BangunDatar` menggunakan abstract class karena seluruh bangun datar memiliki struktur perhitungan luas dan keliling. Sementara itu, `Notifikasi` menggunakan interface karena Email, WhatsApp, dan SMS memiliki mekanisme berbeda, tetapi sama-sama menyediakan fungsi pengiriman pesan.

### 7. Kesimpulan

Melalui praktikum ini, dapat dipahami bahwa abstraction membantu membentuk struktur dasar program, sedangkan polymorphism memungkinkan objek berbeda menggunakan method yang sama dengan implementasi masing-masing.

Penggunaan abstract class dan interface membuat program lebih terstruktur, fleksibel, dan mudah dikembangkan.

### 8. Teknologi

- Bahasa pemrograman: PHP
- Versi: PHP 8.0+
- Konsep: OOP, Abstraction, Interface, dan Polymorphism
