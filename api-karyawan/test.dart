import 'package:flutter/material.dart';

// Fungsi utama (titik awal aplikasi)
void main() {
  runApp(const MyApp());
}

// Root aplikasi
class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false, // Menghilangkan banner debug
      title: 'Profil Futuristik',

      // Menggunakan tema gelap
      theme: ThemeData.dark(),

      // Halaman pertama yang ditampilkan
      home: const ProfilePage(),
    );
  }
}

// Halaman Profil
class ProfilePage extends StatelessWidget {
  const ProfilePage({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      // Background hitam
      backgroundColor: Colors.black,

      // AppBar (bagian atas)
      appBar: AppBar(
        backgroundColor: Colors.transparent, // transparan
        elevation: 0, // hilangkan bayangan
        leading: const Icon(Icons.arrow_back, color: Colors.greenAccent), // tombol back
        title: const Text('Profil Saya'),
        centerTitle: true,

        // Icon di kanan
        actions: const [
          Padding(
            padding: EdgeInsets.only(right: 16),
            child: Icon(Icons.settings, color: Colors.greenAccent),
          )
        ],
      ),

      // Body utama
      body: Container(
        // Background gradient (hitam → hijau gelap)
        decoration: const BoxDecoration(
          gradient: LinearGradient(
            colors: [Color(0xFF000000), Color(0xFF001a0f)],
            begin: Alignment.topCenter,
            end: Alignment.bottomCenter,
          ),
        ),

        child: SingleChildScrollView(
          // Supaya bisa di-scroll
          child: Column(
            children: [
              const SizedBox(height: 20),

              // =========================
              // AVATAR DENGAN EFEK GLOW
              // =========================
              Container(
                decoration: BoxDecoration(
                  shape: BoxShape.circle,

                  // Efek cahaya (glow)
                  boxShadow: [
                    BoxShadow(
                      color: Colors.greenAccent.withOpacity(0.6),
                      blurRadius: 30,
                      spreadRadius: 5,
                    )
                  ],
                ),

                child: const CircleAvatar(
                  radius: 60, // ukuran lingkaran
                  backgroundImage:
                      NetworkImage('https://picsum.photos/200'), // gambar dari internet
                ),
              ),

              const SizedBox(height: 16),

              // =========================
              // NAMA
              // =========================
              const Text(
                'Arifin Noor Asyikin',
                style: TextStyle(
                  fontSize: 22,
                  fontWeight: FontWeight.bold,
                  color: Colors.greenAccent,
                ),
              ),

              const SizedBox(height: 4),

              // =========================
              // ROLE / PEKERJAAN
              // =========================
              const Text(
                'Flutter Developer',
                style: TextStyle(color: Colors.greenAccent),
              ),

              const SizedBox(height: 20),

              // =========================
              // DATA PROFIL (CARD)
              // =========================
              _buildCard(Icons.email, 'Email', 'arifin@poliban.ac.id'),
              _buildCard(Icons.phone, 'Telepon', '+62 812 3456 7890'),
              _buildCard(Icons.location_on, 'Alamat', 'Banjarmasin'),
              _buildCard(Icons.web, 'Website', 'www.simpadu.id'),

              const SizedBox(height: 20),

              // =========================
              // BUTTON EDIT
              // =========================
              _buildButton(
                icon: Icons.edit,
                text: 'Edit Profil',
                color: Colors.greenAccent,
                onTap: () {},
              ),

              const SizedBox(height: 10),

              // =========================
              // BUTTON LOGOUT
              // =========================
              _buildButton(
                icon: Icons.logout,
                text: 'Logout',
                color: Colors.redAccent,
                onTap: () {},
              ),

              const SizedBox(height: 30),
            ],
          ),
        ),
      ),
    );
  }

  // =========================
  // FUNCTION UNTUK CARD DATA
  // =========================
  static Widget _buildCard(IconData icon, String title, String value) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),

      child: Container(
        decoration: BoxDecoration(
          color: Colors.white.withOpacity(0.05), // transparan
          borderRadius: BorderRadius.circular(16),

          // Border hijau
          border: Border.all(color: Colors.greenAccent.withOpacity(0.3)),
        ),

        child: ListTile(
          // Icon di kiri
          leading: CircleAvatar(
            backgroundColor: Colors.greenAccent.withOpacity(0.2),
            child: Icon(icon, color: Colors.greenAccent),
          ),

          // Judul
          title: Text(
            title,
            style: const TextStyle(color: Colors.white70),
          ),

          // Isi data
          subtitle: Text(
            value,
            style: const TextStyle(color: Colors.greenAccent),
          ),
        ),
      ),
    );
  }

  // =========================
  // FUNCTION UNTUK BUTTON
  // =========================
  static Widget _buildButton({
    required IconData icon,
    required String text,
    required Color color,
    required VoidCallback onTap,
  }) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 16),

      child: InkWell(
        onTap: onTap, // aksi saat ditekan
        borderRadius: BorderRadius.circular(16),

        child: Container(
          height: 50,

          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(16),

            // Border tombol
            border: Border.all(color: color),

            // Glow effect
            boxShadow: [
              BoxShadow(
                color: color.withOpacity(0.4),
                blurRadius: 15,
                spreadRadius: 1,
              )
            ],
          ),

          child: Center(
            child: Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: [
                Icon(icon, color: color),
                const SizedBox(width: 8),
                Text(
                  text,
                  style: TextStyle(color: color),
                ),
              ],
            ),
          ),
        ),
      ),
    );
  }
}