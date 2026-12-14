PERTEMUAN-02
Pertemuan kali ini mempelajari bagaimana mempersiapkan Development Environment dengan beberapa tools yang diperlukan dalam proses pengembangan aplikasi. Pertemuan ini juga mengkaji setiap fungsi tools (alat) ataupun aplikasi yang digunakan dan posisinya dalam proses pengembangan. Hal ini bertujuan untuk memberikan pemahaman mendalam terhadap bagaimana proses pengambangan aplikasi kedepannya. Adapun aplikasi yang dipakai meliputi: Local Development Environment Kit, menggunakan Software Laragon, mempersiapkan versi Bahasa pemrograman yang tepat, dalam hal ini menggunakan Bahasa pemrograman PHP v8.6.0, serta mempersiapkan aplikasi manajemen versi Git dan GitHub. Berikut adalah aplikasi yang digunakan:
1. Text Editor : VsCode Integrated Development Environment (IDE)
2. Laragon versi 6.0.0 (Buka Assets dan pilih laragon-wamp.exe)
3. PHP versi 8.6.0 (Pilih VS18 x64 Non Thread Safe Zip File)
4. Git (Pilih Git for Windows/x64 Setup)

Disamping itu, kelas dilanjutkan dengan perkenalan terhadap beberapa perintah (Command) dasar penggunaan Git dan GitHub. Beberapa perintah tersebut meliputi:
1. git init : Perintah dengan fungsi untuk menginisiasi (awal) folder agar dikenali Git
2. git add . : Perintah untuk menambahkan semua file yang sudah dirubah (untuk persiapan push (upload) github
3. git commit -m "first commit" : Command untuk memberikan pesan untuk commit (perubahan)
4. git branch -M main : Command untuk mengganti nama branch sebagai versi Utama dan awal aplikasi yang kita kembangkan
5. git remote add origin https://github.com/rama-dotdev/latihan-1.git : Command untuk menambahkan alamat lengkap GitHub repository yang sudah dipersiapkan sebelumnya
6. git push -u origin main : Command untuk Push (upload) setiap perubahan yang sudah ditambahkan dengan git add sebelumnya

Lalu, sebagai persiapan dalam proses pengembangan, ada beberapa Extension VsCode yang dibutuhkan sebagai pembantu dalam menulis baris-baris kode. Extension sendiri adalah sebuah Software atau paket tambahan yang dibuat untuk satu fungsi spesifik, dalam hal ini fungsi yang diberikan berkenaan dengan alat bantu, dukungan, dan debugger agar aktifitas ngoding kita bisa lebih cepat. Unutk menginstall Extension di VsCode yaitu dengan membukan VsCode, lalu pilih tab Extension dan cari extension berikut:
1. PHP (oleh Devsense)
2. Auto Complete Tag (oleh Jun Han)
3. Auto Close Tag (oleh Jun Han)
4. Prettier - Code Formatter (oleh Prettier)