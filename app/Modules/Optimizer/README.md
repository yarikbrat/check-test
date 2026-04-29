# Image Optimizer Module

## Table of Contents

- [Quick Start](#quick-start)
- [Overview](#overview)
- [Key Benefits](#key-benefits)
- [Architecture](#architecture)
- [Core Components](#core-components)
- [WebP Detection System](#webp-detection-system)
- [Technical Details](#technical-details)
- [Requirements](#requirements)
- [Usage Examples](#usage-examples)
- [Performance Considerations](#performance-considerations)
- [Limitations](#limitations)
- [Troubleshooting](#troubleshooting)
- [File Structure](#file-structure)
- [Integration Notes](#integration-notes)

## Quick Start

1. **Module is automatically enabled** through theme configuration in
   `app/config.php`
2. **Configure settings**: Go to **Tools → Image Optimizer** in WordPress admin
3. **Adjust quality settings** (optional): Modify JPEG/PNG/WebP quality levels
4. **Images are automatically optimized** on upload - no manual intervention
   needed

To disable the module, remove `'Headless\Modules\Optimizer\OptimizerManager'`
from the modules array in `app/config.php`.

## Overview

The Optimizer module is a sophisticated WordPress image optimization system that
automatically compresses images and converts them to WebP format for better
performance. It features intelligent browser support detection, configurable
quality settings, and seamless integration with WordPress media handling.

## Key Benefits

- **Automatic Optimization**: Compresses JPEG, PNG, and WebP images on upload
- **WebP Conversion**: Creates WebP versions for modern browsers with fallback
  support
- **Smart Browser Detection**: Multi-level WebP support detection with
  session/cookie management
- **Admin Configuration**: Intuitive settings interface for quality control
- **Content Replacement**: Automatically serves WebP images to supported
  browsers
- **Cleanup Management**: Removes WebP files when attachments are deleted

## Architecture

```
OptimizerManager (Entry Point)
    ↓
ImageOptimizer (Main Controller)
    ↓
┌─────────────────┬─────────────────┐
│   Settings      │  ImageProcessor │
│ (Admin Config)  │ (Core Logic)    │
└─────────────────┴─────────────────┘
                    ↓
            WebpSupport (Browser Detection)
```

### Component Responsibilities

- **OptimizerManager**: Module registration and bootstrap
- **ImageOptimizer**: WordPress hook integration and orchestration
- **Settings**: Admin interface and configuration management
- **ImageProcessor**: Image optimization, WebP conversion, and URL replacement
- **WebpSupport**: Sophisticated browser WebP capability detection

## Core Components

### OptimizerManager

The module entry point that implements the `Registrable` interface and
initializes the ImageOptimizer. It's loaded through the main theme configuration
in `app/config.php`.

### ImageOptimizer

Main controller class that hooks into WordPress media handling:

**WordPress Hooks:**

- `wp_handle_upload`: Optimizes images immediately after upload
- `wp_generate_attachment_metadata`: Processes all image sizes during metadata
  generation
- `delete_attachment`: Cleans up WebP files when attachments are deleted
- `the_content`: Replaces image URLs in post content with WebP versions
- `post_thumbnail_html`: Replaces featured images with WebP versions
- `wp_get_attachment_image_src`: Replaces attachment image sources
- `wp_calculate_image_srcset`: Replaces responsive image sources

### Settings

Provides admin interface under **Tools → Image Optimizer** with configurable
settings:

- **JPEG Quality** (0-100, default: 85): Compression quality for JPEG images
- **PNG Compression** (0-9, default: 6): Compression level for PNG images
- **WebP Quality** (0-100, default: 75): Quality for WebP conversion
- **Enable WebP Conversion** (default: true): Toggle WebP generation

All settings are stored in WordPress options with proper sanitization and
validation.

### ImageProcessor

Core image processing engine that handles:

- **Image Optimization**: Uses PHP GD functions to compress images
- **WebP Conversion**: Converts JPEG/PNG to WebP with transparency preservation
- **Content Replacement**: Replaces image URLs in HTML content with WebP
  alternatives
- **URL Management**: Handles URL-to-path conversion and WebP file existence
  checking

**Optimization Methods:**

- `optimize_image()`: Main optimization dispatcher based on MIME type
- `optimize_jpeg()`: JPEG compression with configurable quality
- `optimize_png()`: PNG compression with configurable compression level
- `optimize_webp()`: WebP re-compression
- `convert_to_webp()`: Format conversion with transparency handling

## WebP Detection System

The module features a sophisticated 4-level WebP browser support detection
system:

### Detection Flow (Priority Order)

```
1. Session Check (Fastest)
   ↓ (if not found)
2. Cookie Check (Persistent)
   ↓ (if not found)
3. HTTP_ACCEPT Header (Server-side)
   ↓ (if not found)
4. JavaScript Fallback (Client-side)
   ↓
5. Default Fallback (Set to false)
```

### Key Features

**Dynamic Naming Scheme:**

- Session keys: `webp_supported_{hash}`
- Cookie names: `webp_support_{hash}`
- Hash: 32-character MD5 of HTTP_ACCEPT header

**Session Priority:** Session values override cookies for current request
performance.

**Cookie Management:**

- 30-day expiration
- Accessible to JavaScript
- Uses WordPress constants (COOKIEPATH, COOKIE_DOMAIN)

**JavaScript Detection:**

- Canvas-based WebP support test
- Automatically sets cookie for future requests
- Only injected on frontend when no cookie exists

### Detection Implementation

```php
public static function browser_supports_webp(): bool {
    // 1. Session check (highest priority)
    if (isset($_SESSION[$session_key]) && $_SESSION[$session_key] === true) {
        return true;
    }

    // 2. Cookie check
    if (!empty($_COOKIE[$cookie_name]) && $_COOKIE[$cookie_name] === '1') {
        $_SESSION[$session_key] = true;
        return true;
    }

    // 3. HTTP_ACCEPT header detection
    if (!empty($_SERVER['HTTP_ACCEPT']) &&
        str_contains($_SERVER['HTTP_ACCEPT'], 'image/webp')) {
        self::set_webp_support_true();
        return true;
    }

    // 4. JavaScript fallback (injected in footer)
    if (!is_admin() && !isset($_COOKIE[$cookie_name])) {
        self::inject_webp_detection_script();
    }

    // 5. Default fallback
    self::set_webp_support_false();
    return false;
}
```

## Technical Details

### File Management

**WebP File Naming:**

- Original: `image.jpg` → WebP: `image.webp`
- Original: `photo.png` → WebP: `photo.webp`
- Location: Same directory as original file

**URL Replacement:**

- Content: Regex-based replacement in HTML content
- Attributes: Direct URL replacement in image sources
- Srcset: Responsive image source replacement
- Fallback: Always falls back to original if WebP doesn't exist

### Session Management

- Session started in ImageOptimizer constructor
- Required for WebP detection caching
- Affects every request (potential performance consideration)

### Error Handling

- GD library availability checks before image processing
- Failed WebP conversion cleanup (removes empty files)
- Error logging for conversion failures
- Graceful fallback to original images

## Requirements

### PHP Requirements

- **PHP Version**: 7.4+ (strict types enabled)
- **GD Extension**: Required for image processing
    - `imagecreatefromjpeg()`, `imagejpeg()`
    - `imagecreatefrompng()`, `imagepng()`
    - `imagecreatefromwebp()`, `imagewebp()`
    - `imagepalettetotruecolor()` (optional, for PNG optimization)

### WordPress Requirements

- WordPress 5.0+ (for modern media handling)
- Session support enabled
- Proper file permissions for uploads directory

## Usage Examples

### Image Upload Process

1. User uploads image through WordPress media uploader
2. `wp_handle_upload` filter triggers optimization
3. Image is compressed according to quality settings
4. WebP version is created (if enabled)
5. Process repeats for all generated image sizes

### Content Delivery

1. Page request triggers WebP browser detection
2. If WebP supported, content filters replace image URLs
3. WebP versions served to supported browsers
4. Original formats served to unsupported browsers

### Configuration

Access settings via WordPress admin:

1. Go to **Tools → Image Optimizer**
2. Adjust quality settings as needed
3. Enable/disable WebP conversion
4. Save changes

## Performance Considerations

### Session Overhead

- Session starts on every request for WebP detection
- Consider impact on high-traffic sites

### JavaScript Injection

- Detection script injected on first visit for unknown browsers
- Only affects frontend, not admin or AJAX requests

### Image Processing

- GD library operations can be CPU-intensive
- Consider server resources for large image uploads

## Limitations

- **No retroactive optimization**: Only processes images uploaded after module
  activation
- **No on-the-fly optimization**: Images are optimized during upload, not on
  display
- **GD library dependency**: Requires PHP GD extension for image processing
- **Session requirement**: Needs PHP sessions enabled for optimal WebP detection
- **Server-side processing**: May increase upload time for large images
- **No bulk optimization**: Existing images must be manually re-uploaded for
  optimization

## Troubleshooting

### Common Issues

**WebP images not generating:**

- Check if GD WebP functions are available: `imagewebp()` and
  `imagecreatefromwebp()`
- Verify write permissions in uploads directory
- Check error logs for conversion failures

**Session errors:**

- Ensure PHP sessions are enabled on server
- Check for conflicts with other session-based plugins
- Verify session storage directory permissions

**Images not being optimized:**

- Confirm module is enabled in `app/config.php`
- Check if images are being uploaded through WordPress media handler
- Verify GD library is installed and enabled

**WebP not serving to supported browsers:**

- Clear browser cookies and test again
- Check if JavaScript is enabled (for client-side detection)
- Verify WebP files exist in uploads directory

### Debug Mode

Add to `wp-config.php` to enable debug logging:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

Check `wp-content/debug.log` for image processing errors.

## Usage Examples

### Programmatic WebP Support Check

```php
use Headless\Modules\Optimizer\ImageOptimizer\WebpSupport;

// Check if current browser supports WebP
if (WebpSupport::browser_supports_webp()) {
    // Serve WebP images or enable WebP features
} else {
    // Fallback to original formats
}
```

### Disable WebP for Specific Contexts

```php
// In template files or functions
add_filter('the_content', function($content) {
    // Disable WebP replacement for specific post types
    if (is_single() && get_post_type() === 'custom_type') {
        remove_filter('the_content', [$imageOptimizer, 'replace_images_with_webp']);
    }
    return $content;
});
```

### Custom Quality Settings

```php
// Programmatically adjust quality (overrides admin settings)
add_filter('option_baseline_jpeg_quality', function($quality) {
    return 90; // Higher quality for specific use case
});
```

## File Structure

```
app/Modules/Optimizer/
├── OptimizerManager.php          # Module registration
└── ImageOptimizer/
    ├── Settings.php              # Admin interface
    ├── ImageOptimizer.php        # Main controller
    ├── ImageProcessor.php        # Core processing
    └── WebpSupport.php           # Browser detection
```

## Integration Notes

The Optimizer module is automatically loaded through the theme's configuration
system in `app/config.php` and requires no additional setup beyond WordPress
activation.

All optimization processes are transparent to end users and work seamlessly with
existing WordPress media workflows, including the media library, featured
images, and content editors.
