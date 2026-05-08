# Bricks Builder Setup Guide for CDT Blog Template

## Layout Structure

### Desktop Layout (2 columns)
```
┌─────────────────────────────────────────┐
│         Hero Section (full width)       │
├──────────────────────────┬──────────────┤
│                          │              │
│   Main Content           │  TOC (sticky)│
│   - Author Header        │  [cdt_toc]   │
│   - Post Content         │              │
│   - Author Card          │              │
│                          │              │
└──────────────────────────┴──────────────┘
```

### Mobile Layout (stacked)
```
┌─────────────────────┐
│   Hero Section      │
├─────────────────────┤
│   TOC               │
│   [cdt_toc]         │
├─────────────────────┤
│   Author Header     │
├─────────────────────┤
│   Post Content      │
├─────────────────────┤
│   Author Card       │
└─────────────────────┘
```

## Step-by-Step Setup in Bricks

### 1. Edit Single Post Template
Go to: **Bricks → Templates → Single Post**

### 2. Create Layout Structure

**After the hero section**, add:

#### Container (2-column layout)
- Add **Container** element
- Settings:
  - Direction: Row
  - Gap: 40px
  - Desktop: 2 columns (70% / 30%)
  - Mobile: 1 column (stack)

#### Left Column (Main Content)
- Add **Container** (nested)
- Add **Code** element → `[cdt_author_header]`
- Add **Post Content** element
- Add **Code** element → `[cdt_author_card]`

#### Right Column (TOC - Desktop only)
- Add **Container** (nested)
- Add **Code** element → `[cdt_toc]`
- Mobile Settings: Hide on mobile (or move to top)

### 3. Mobile TOC Placement

**Option A: Show TOC under hero on mobile**
- Add **Code** element right after hero section
- Insert: `[cdt_toc]`
- Desktop Settings: Hide on desktop
- Mobile Settings: Show on mobile

**Option B: Keep TOC in sidebar (auto-stacks)**
- The 2-column container will automatically stack on mobile
- TOC will appear after content on mobile

## CSS Classes for Bricks

Add these custom classes in Bricks for better control:

### Container Classes
```
.blog-layout-container {
  display: flex;
  gap: 40px;
}

@media (max-width: 768px) {
  .blog-layout-container {
    flex-direction: column;
  }
}

.blog-main-content {
  flex: 1;
  max-width: 100%;
}

.blog-sidebar {
  width: 300px;
  flex-shrink: 0;
}

@media (max-width: 768px) {
  .blog-sidebar {
    width: 100%;
    order: -1; /* Move TOC above content on mobile */
  }
}
```

## Quick Setup (Recommended)

1. **After hero section**, add **Section** element
2. Set Section to **2 columns** (Desktop: 70/30, Mobile: 100)
3. **Left column**:
   - Code: `[cdt_author_header]`
   - Post Content
   - Code: `[cdt_author_card]`
4. **Right column**:
   - Code: `[cdt_toc]`
5. **Mobile settings** on right column:
   - Order: -1 (moves to top)
   - Or hide and add separate TOC after hero

## Testing

1. Activate plugin
2. Edit a blog post with multiple H2 headings
3. View on desktop: TOC should be sticky on right
4. View on mobile: TOC should be under hero or stack naturally
