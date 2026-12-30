import 'package:flutter/material.dart';
import '../core/app_theme.dart';
import '../widgets/app_logo.dart';

class BlogArticle {
  const BlogArticle(this.category, this.title, this.minutes, this.body, this.image);
  final String category;
  final String title;
  final int minutes;
  final String body;
  final String image;
}

const _articles = [
  BlogArticle(
    'Strategi',
    'Digital Branding: Strategi UMKM Bertahan Global',
    5,
    'Brand digital yang kuat dimulai dari identitas visual yang konsisten, foto produk yang kredibel, dan pesan yang mudah dipahami pelanggan. Fokus pada satu citra merek, lalu gunakan secara konsisten di marketplace dan media sosial.',
    'assets/images/blog_01.png',
  ),
  BlogArticle(
    'Fotografi',
    'Pentingnya Visual Branding & Fotografi',
    8,
    'Foto produk adalah titik kontak pertama pelanggan dengan produk. Cahaya yang merata, latar bersih, dan sudut yang konsisten membuat produk terlihat lebih profesional dan membantu membangun kepercayaan.',
    'assets/images/blog_02.png',
  ),
  BlogArticle(
    'Tips',
    '11 Tips Foto Produk Berkelas Pakai HP',
    10,
    'Gunakan cahaya dekat jendela, bersihkan lensa, aktifkan grid, hindari zoom digital, dan pertahankan latar yang sederhana. Edit secukupnya agar warna produk tidak menipu pelanggan.',
    'assets/images/blog_03.png',
  ),
  BlogArticle(
    'Tutorial',
    'Langkah Upload Produk Marketplace Shopee/Tokopedia',
    12,
    'Pilih foto sampul rasio 1:1, tempatkan produk pada kategori akurat, tulis deskripsi dengan manfaat yang jelas, dan pastikan setiap varian memiliki harga serta stok yang benar.',
    'assets/images/blog_04.png',
  ),
];

class BlogScreen extends StatelessWidget {
  const BlogScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return SafeArea(
      child: ListView(
        padding: const EdgeInsets.fromLTRB(20, 18, 20, 32),
        children: [
          const AppLogo(compact: true),
          const SizedBox(height: 24),
          Text('Blog & Artikel', style: Theme.of(context).textTheme.headlineMedium),
          const SizedBox(height: 16),
          ..._articles.map((article) => Padding(
                padding: const EdgeInsets.only(bottom: 16),
                child: Card(
                  clipBehavior: Clip.antiAlias,
                  child: InkWell(
                    onTap: () => Navigator.of(context).push(
                      MaterialPageRoute(builder: (_) => ArticleDetailScreen(article: article)),
                    ),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Image.asset(article.image, width: double.infinity, height: 150, fit: BoxFit.cover),
                        Padding(
                          padding: const EdgeInsets.all(18),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(article.category.toUpperCase(), style: const TextStyle(color: AppColors.primary, fontWeight: FontWeight.w900, letterSpacing: 1)),
                              const SizedBox(height: 8),
                              Text(article.title, style: const TextStyle(fontSize: 18, fontWeight: FontWeight.w800)),
                              const SizedBox(height: 10),
                              Text('${article.minutes} menit membaca'),
                            ],
                          ),
                        ),
                      ],
                    ),
                  ),
                ),
              )),
        ],
      ),
    );
  }
}

class ArticleDetailScreen extends StatelessWidget {
  const ArticleDetailScreen({super.key, required this.article});

  final BlogArticle article;

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Artikel')),
      body: ListView(
        padding: const EdgeInsets.fromLTRB(20, 4, 20, 32),
        children: [
          ClipRRect(
            borderRadius: BorderRadius.circular(20),
            child: Image.asset(article.image, height: 210, fit: BoxFit.cover),
          ),
          const SizedBox(height: 20),
          Text(article.category.toUpperCase(), style: const TextStyle(color: AppColors.primary, fontWeight: FontWeight.w900, letterSpacing: 1)),
          const SizedBox(height: 8),
          Text(article.title, style: Theme.of(context).textTheme.headlineMedium),
          const SizedBox(height: 8),
          Text('${article.minutes} menit membaca'),
          const SizedBox(height: 24),
          Text(article.body, style: const TextStyle(fontSize: 16, height: 1.7)),
          const SizedBox(height: 20),
          const Text(
            'Konten artikel pada aplikasi mengikuti ringkasan artikel statis di website. Untuk pengelolaan artikel dinamis, website perlu memiliki tabel artikel terlebih dahulu.',
            style: TextStyle(color: AppColors.muted, fontStyle: FontStyle.italic),
          ),
        ],
      ),
    );
  }
}
