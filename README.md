# CDT Custom Features Plugin

**Version:** 2.7.0  
**Author:** Muhammad Abdullah  
**WordPress:** 5.0+  
**PHP:** 7.4+

## Features

### 1. Table of Contents
- Automatically generates TOC from H2 headings
- Sticky positioning
- Smooth scroll to sections
- Active section highlighting
- Only shows H2 headings (like Ape-X blog)

### 2. Author Features
- Author header with image and link
- Author card with bio and LinkedIn
- Person Schema for author pages
- BlogPosting Schema for articles

## Usage

### In Bricks Builder:

#### Table of Contents
1. Add a **Code** element where you want the TOC
2. Insert shortcode: `[cdt_toc]`
3. TOC will auto-generate from H2 headings in the post

#### Author Header (top of article)
1. Add a **Code** element at the top of your post template
2. Insert shortcode: `[cdt_author_header]`

#### Author Card (bottom of article)
1. Add a **Code** element at the bottom of your post template
2. Insert shortcode: `[cdt_author_card]`

### Setting Author Information

When editing a post, you'll see an "Author Information" meta box with:
- **Author Bio**: Short description for the author card
- **LinkedIn URL**: Link to author's LinkedIn profile
- **Author Image**: Upload custom author image

### Schema Implementation

The plugin automatically adds:
- **BlogPosting Schema** on single posts (includes author, dates, images)
- **Person Schema** on author archive pages (includes LinkedIn as sameAs)

### For RankMath Users

This plugin works alongside RankMath. The schema is additive and follows Schema.org standards. RankMath can handle additional schema types while this plugin focuses on Author and Article schema.

## Recommended Setup

1. **Single Post Template (Bricks)**:
   - Add `[cdt_author_header]` after the title
   - Add `[cdt_toc]` in a sidebar or before content
   - Add `[cdt_author_card]` after the content

2. **Author Archive Template**:
   - Person Schema is automatically added
   - Display author bio and posts list

## Customization

Edit CSS in: `assets/style.css`
Edit JS in: `assets/toc.js`


## Installation

1. Download `cdt-custom-features-v2.7.0.zip`
2. Go to WordPress Admin → Plugins → Add New → Upload Plugin
3. Upload the zip file and activate
4. Configure author information in post editor

## Changelog

### Version 2.7.0
- Table of Contents with H2 headings
- Author header and card shortcodes
- BlogPosting and Person Schema
- Custom author meta fields
- Sticky TOC with active section highlighting

## Support

For issues or questions, contact:
- **Author:** Muhammad Abdullah
- **WhatsApp:** +92 337 4840228

## License

This plugin is proprietary software developed for Cairns Discovery Tours.
