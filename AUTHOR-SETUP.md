# Author Management System - Setup Guide

## ✅ New Dynamic Author System

The plugin now includes a **WP-Admin dashboard menu** for managing authors dynamically.

## 📋 How to Use

### 1. Add Authors in WP-Admin

Go to: **WP-Admin → Authors → Add New Author**

Fill in:
- **Title**: Author's full name (e.g., "Maryanne Johnson")
- **Content Editor**: Author bio (full description)
- **Featured Image**: Author profile photo
- **Job Title**: Optional (e.g., "Travel Expert")
- **LinkedIn URL**: Optional

Click **Publish**

### 2. Assign Author to Blog Posts

When editing a blog post:
1. Look for **"Select Author"** box in the right sidebar
2. Choose the author from dropdown
3. Update/Publish the post

### 3. Use Shortcodes (Same as Before)

**In Bricks Builder:**

**Author Header** (top of article):
```
[cdt_author_header]
```

**Author Card** (bottom of article):
```
[cdt_author_card]
```

## 🎯 Features

### Author Header
- Shows author photo (50x50)
- "Written by [Author Name]"
- Links to author page

### Author Card
- Larger author photo (100x100)
- Author name with link
- Job title (if set)
- Full bio
- LinkedIn button (if set)

### Author Page
- Automatic Person Schema
- LinkedIn as sameAs
- SEO optimized

### Blog Post Schema
- BlogPosting Schema
- Includes author information
- Links to author page

## 📝 Example: Adding Maryanne

1. **Go to**: Authors → Add New Author
2. **Title**: Maryanne Johnson
3. **Content**: 
   ```
   Maryanne has been helping travelers discover Cairns for over 28 years. 
   As the founder of Cairns Discovery Tours, she brings local expertise 
   and passion to every tour recommendation.
   ```
4. **Featured Image**: Upload Maryanne's photo
5. **Job Title**: Founder & Travel Expert
6. **LinkedIn**: https://linkedin.com/in/maryanne-johnson
7. **Publish**

Then when editing blog posts, select "Maryanne Johnson" from the author dropdown.

## 🔄 Migration from Old System

The old per-post author fields are removed. All author data is now centralized in the Authors menu.

Benefits:
- Update author info once, applies to all posts
- Consistent author data across site
- Easy to manage multiple authors
- Author pages with proper URLs and Schema

## 🌐 Author Page URLs

Each author gets their own page:
- URL format: `yoursite.com/cdt_author/maryanne-johnson/`
- Includes Person Schema
- Can be customized with Bricks Builder

## 💡 Tips

- Add all authors before assigning to posts
- Use high-quality author photos (at least 400x400px)
- Keep bios concise but informative (2-3 paragraphs)
- LinkedIn is optional but recommended for SEO
