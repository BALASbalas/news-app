class News {
  final int id;
  final String title;
  final String description;
  final String imageUrl;
  final String datetime;
  final String url;
  final String author;

  News({
    required this.id,
    required this.title,
    required this.description,
    required this.imageUrl,
    required this.datetime,
    required this.url,
    required this.author,
  });

  factory News.fromJson(Map<String, dynamic> json, int index) {
    return News(
      id: index,
      title: json['title'] ?? '',
      description: json['description'] ?? '',
      imageUrl: json['urlToImage'] ?? '',
      datetime: json['publishedAt'] ?? '',
      url: json['url'] ?? '',
      author: json['author'] ??
          json['source']?['name'] ??
          'Unknown',
    );
  }
}
