import 'dart:convert';
import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'package:news_app/model.dart';

void main() {
  runApp(const NewsApp());
}

class NewsApp extends StatelessWidget {
  const NewsApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      debugShowCheckedModeBanner: false,
      title: 'News App',
      home: MyNewsApp(),
    );
  }
}

class MyNewsApp extends StatefulWidget {
  const MyNewsApp({super.key});

  @override
  State<MyNewsApp> createState() => _MyNewsAppState();
}

class _MyNewsAppState extends State<MyNewsApp> {
  final bool isLoading = true;
  final String errorMessage = '';
  List<News> news = [];

  final String apiKey = 'e844fe3328de46a7bb9b581e7c486abf';
  final String apiUrl = 'https://newsapi.org/v2/top-headlines?country=us';

  @override
  Widget build(BuildContext context) {
    void initState() {
      super.initState();
      fetchNews();
    }

    Future<void> fetchNews() async {
      try {
        final 
      } catch (e) {
        
      }
    }
    return Container();
  }
}
