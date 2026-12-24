<?php

/**
 * @license MIT
 * Copyright (c) 2024 Pedro Rigolin.
 * 
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 * 
 * The above copyright notice and this permission notice shall be included in all
 * copies or substantial portions of the Software.
 * 
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
 * SOFTWARE.
 * 
 * Imgconverter
 * @author    Pedro Rigolin
 * @link      https://github.com/pedrohrigolin/Img-Converter-PHP
 * @version   1.0.0
 */
class Imgconverter {

    private $error = [

        'origin' => '', 
        'mime_type' => '', 
        'delete' => '',
        'filename' => '', 
        'destination' => '', 
        'format' => '', 
        'quality' => '',
        'background' => '',
        'libraryc' => '',
        'libraryu' => '',
        'msg' => '',
        'etype' => '',
        'eline' => ''

    ];

    private $msg = '';

    private $params = [

        'format' => null,
        'destination' => null,
        'filename' => null,
        'quality' => null,
        'delete' => null,
        'background' => null

    ];

    // Define os parâmetros que serão usados ao criar pdf. Valor 0 em height e width significa automatico.
    private $pdf = [

        'width' => 0,
        'height' => 0,
        'resize' => true,
        'bestfit' => true,
        'mode' => 0

    ];

    // TODO: Arrumar a ordem dos parâmteros.

    // Variable to store the chosen library and used library for image conversion.
    private $getLibs = [
        'chosenLibrary' => '',
        'usedLibrary' => ''
    ];

    private $library;

    private $strict = false;

    private $brightness = 127.5;

    private $filename = [

        'filename' => null,
        'path' => null

    ];

    private const FORMATS = [
        '3fr' => '3fr',
        '3g2' => '3g2',
        '3gp' => '3gp',
        'aai' => 'aai',
        'ai' => 'ai',
        'apng' => 'apng',
        'art' => 'art',
        'arw' => 'arw',
        'avi' => 'avi',
        'avif' => 'avif',
        'avs' => 'avs',
        'bgr' => 'bgr',
        'bgra' => 'bgra',
        'bgro' => 'bgro',
        'bie' => 'bie',
        'bmp' => 'bmp',
        'bmp2' => 'bmp',
        'bmp3' => 'bmp',
        'brf' => 'brf',
        'cal' => 'cal',
        'cals' => 'cals',
        'canvas' => 'canvas',
        'caption' => 'caption',
        'cin' => 'cin',
        'cip' => 'cip',
        'clip' => 'clip',
        'cmyk' => 'cmyk',
        'cmyka' => 'cmyka',
        'cr2' => 'cr2',
        'cr3' => 'cr3',
        'crw' => 'crw',
        'cur' => 'cur',
        'cut' => 'cut',
        'data' => 'data',
        'dcm' => 'dcm',
        'dcr' => 'dcr',
        'dcx' => 'dcx',
        'dds' => 'dds',
        'dfont' => 'dfont',
        'dng' => 'dng',
        'dpx' => 'dpx',
        'dxt1' => 'dxt1',
        'dxt5' => 'dxt5',
        'epdf' => 'pdf',
        'epi' => 'epi',
        'eps' => 'eps',
        'eps2' => 'eps',
        'eps3' => 'eps',
        'epsf' => 'eps',
        'epsi' => 'epsi',
        'ept' => 'ept',
        'ept2' => 'ept',
        'ept3' => 'ept',
        'erf' => 'erf',
        'fax' => 'fax',
        'file' => 'file',
        'fits' => 'fits',
        'flv' => 'flv',
        'fractal' => 'fractal',
        'ftp' => 'ftp',
        'fts' => 'fts',
        'g3' => 'g3',
        'g4' => 'g4',
        'gif' => 'gif',
        'gif87' => 'gif',
        'gradient' => 'gradient',
        'gray' => 'gray',
        'graya' => 'graya',
        'group4' => 'group4',
        'h' => 'h',
        'hald' => 'hald',
        'hdr' => 'hdr',
        'heic' => 'heic',
        'heif' => 'heif',
        'histogram' => 'histogram',
        'hrz' => 'hrz',
        'htm' => 'html',
        'html' => 'html',
        'http' => 'http',
        'https' => 'https',
        'icb' => 'icb',
        'ico' => 'ico',
        'icon' => 'ico',
        'iiq' => 'iiq',
        'info' => 'info',
        'inline' => 'inline',
        'ipl' => 'ipl',
        'isobrl' => 'isobrl',
        'isobrl6' => 'isobrl6',
        'j2c' => 'j2c',
        'j2k' => 'j2k',
        'jbg' => 'jbg',
        'jbig' => 'jbig',
        'jng' => 'jng',
        'jnx' => 'jnx',
        'jp2' => 'jp2',
        'jpc' => 'jpc',
        'jpe' => 'jpg',
        'jpeg' => 'jpg',
        'jpg' => 'jpg',
        'jpm' => 'jpm',
        'jps' => 'jps',
        'jpt' => 'jpt',
        'json' => 'json',
        'k25' => 'k25',
        'kdc' => 'kdc',
        'label' => 'label',
        'm2v' => 'm2v',
        'm4v' => 'm4v',
        'mac' => 'mac',
        'magick' => 'magick',
        'map' => 'map',
        'mask' => 'mask',
        'mat' => 'mat',
        'matte' => 'matte',
        'mef' => 'mef',
        'miff' => 'miff',
        'mkv' => 'mkv',
        'mng' => 'mng',
        'mono' => 'mono',
        'mov' => 'mov',
        'mp4' => 'mp4',
        'mpc' => 'mpc',
        'mpeg' => 'mpeg',
        'mpg' => 'mpg',
        'mrw' => 'mrw',
        'msl' => 'msl',
        'mtv' => 'mtv',
        'mvg' => 'mvg',
        'nef' => 'nef',
        'nrw' => 'nrw',
        'null' => 'null',
        'orf' => 'orf',
        'otb' => 'otb',
        'otf' => 'otf',
        'pal' => 'pal',
        'palm' => 'palm',
        'pam' => 'pam',
        'pattern' => 'pattern',
        'pbm' => 'pbm',
        'pcd' => 'pcd',
        'pcds' => 'pcds',
        'pcl' => 'pcl',
        'pct' => 'pct',
        'pcx' => 'pcx',
        'pdb' => 'pdb',
        'pdf' => 'pdf',
        'pdfa' => 'pdf',
        'pef' => 'pef',
        'pes' => 'pes',
        'pfa' => 'pfa',
        'pfb' => 'pfb',
        'pfm' => 'pfm',
        'pgm' => 'pgm',
        'pgx' => 'pgx',
        'picon' => 'picon',
        'pict' => 'pict',
        'pix' => 'pix',
        'pjpeg' => 'jpg',
        'plasma' => 'plasma',
        'png' => 'png',
        'png00' => 'png',
        'png24' => 'png',
        'png32' => 'png',
        'png48' => 'png',
        'png64' => 'png',
        'png8' => 'png',
        'pnm' => 'pnm',
        'pocketmod' => 'pocketmod',
        'ppm' => 'ppm',
        'preview' => 'preview',
        'ps' => 'ps',
        'ps2' => 'ps',
        'ps3' => 'ps',
        'psb' => 'psb',
        'psd' => 'psd',
        'ptif' => 'ptif',
        'pwp' => 'pwp',
        'radial-gradient' => 'radial-gradient',
        'raf' => 'raf',
        'ras' => 'ras',
        'raw' => 'raw',
        'rgb' => 'rgb',
        'rgba' => 'rgba',
        'rgbo' => 'rgbo',
        'rgf' => 'rgf',
        'rla' => 'rla',
        'rle' => 'rle',
        'rmf' => 'rmf',
        'rw2' => 'rw2',
        'scr' => 'scr',
        'sct' => 'sct',
        'sfw' => 'sfw',
        'sgi' => 'sgi',
        'shtml' => 'html',
        'six' => 'six',
        'sixel' => 'sixel',
        'sparse-color' => 'sparse-color',
        'sr2' => 'sr2',
        'srf' => 'srf',
        'stegano' => 'stegano',
        'sun' => 'sun',
        'text' => 'text',
        'tga' => 'tga',
        'thumbnail' => 'thumbnail',
        'tiff' => 'tiff',
        'tiff64' => 'tiff',
        'tile' => 'tile',
        'tim' => 'tim',
        'ttc' => 'ttc',
        'ttf' => 'ttf',
        'txt' => 'txt',
        'ubrl' => 'ubrl',
        'ubrl6' => 'ubrl6',
        'uil' => 'uil',
        'uyvy' => 'uyvy',
        'vda' => 'vda',
        'vicar' => 'vicar',
        'vid' => 'vid',
        'video' => 'video',
        'viff' => 'viff',
        'vips' => 'vips',
        'vst' => 'vst',
        'wbmp' => 'wbmp',
        'webm' => 'webm',
        'webp' => 'webp',
        'wmv' => 'wmv',
        'wpg' => 'wpg',
        'x' => 'x',
        'x3f' => 'x3f',
        'xbm' => 'xbm',
        'xc' => 'xc',
        'xcf' => 'xcf',
        'xpm' => 'xpm',
        'xps' => 'xps',
        'xv' => 'xv',
        'xwd' => 'xwd',
        'ycbcr' => 'ycbcr',
        'ycbcra' => 'ycbcra',
        'yuv' => 'yuv',
        'doc' => 'doc',
        'docx' => 'docx',
        'xls' => 'xls',
        'xlsx' => 'xlsx',
        'ppt' => 'ppt',
        'pptx' => 'pptx',
        'exr' => 'exr',
        'hdr' => 'hdr',
        'svg' => 'svg',
        'ps' => 'ps',
        'xwd' => 'xwd',
        'rwz' => 'rwz',
        'fff' => 'fff',
        'mrw' => 'mrw',
        'jxl' => 'jxl',
        'jxr' => 'jxr',
        'jpf' => 'jpf',
    ];

    private const MIME_TYPES = [

        // JPEG
        'image/jpeg', 'image/pjpeg',
    
        // PNG
        'image/png', 'image/x-png',
    
        // AVIF
        'image/avif',
    
        // HEIC/HEIF
        'image/heic', 'image/heif', 'image/heif-sequence',
    
        // TIFF
        'image/tiff', 'image/tiff-fx', 'image/tif',
    
        // WebP
        'image/webp',
    
        // GIF
        'image/gif',
    
        // ICO/ICON
        'image/x-icon', 'image/x-ico', 'image/vnd.microsoft.icon',
    
        // PDF
        'application/pdf', 'application/force-download', 'application/x-download', 'binary/octet-stream',
    
        // BMP
        'image/bmp', 'image/x-bmp', 'image/x-ms-bmp', 'image/x-bitmap', 'image/x-xbitmap', 'image/x-win-bitmap', 'image/x-windows-bmp', 'image/ms-bmp', 'application/bmp', 'application/x-bmp', 'application/x-win-bitmap',
    
        // SVG
        'image/svg+xml', 'application/xml', 'text/xml',
    
        // RAW (various formats)
        'image/x-3fr', 'image/x-adobe-dng', 'image/x-arw', 'image/x-cr2', 'image/x-cr3', 'image/x-crw', 'image/x-dcr', 'image/x-dng', 'image/x-erf', 'image/x-fff', 'image/x-gpr', 'image/x-iiq', 'image/x-k25', 'image/x-kdc', 'image/x-mef', 'image/x-mos', 'image/x-mrw', 'image/x-nef', 'image/x-nrw', 'image/x-orf', 'image/x-pef', 'image/x-ptx', 'image/x-raf', 'image/x-raw', 'image/x-rw2', 'image/x-rwl', 'image/x-rwz', 'image/x-sr2', 'image/x-srf', 'image/x-srw', 'image/x-x3f',
    
        // PSD (Photoshop)
        'image/vnd.adobe.photoshop', 'image/x-photoshop',
    
        // EXR (OpenEXR)
        'image/x-exr',
    
        // HDR (High Dynamic Range)
        'image/vnd.radiance',
    
        // PPM/PGM/PBM
        'image/x-portable-pixmap', 'image/x-portable-graymap', 'image/x-portable-bitmap',
    
        // XWD (X Window Dump)
        'image/x-xwindowdump',
    
        // PCX
        'image/x-pcx',
    
        // TGA
        'image/x-tga',
    
        // IFF
        'image/x-iff',
    
        // PICT
        'image/x-pict',
    
        // XBM/XPM
        'image/x-xbitmap', 'image/x-xpixmap',
    
        // JPEG 2000 and variations
        'image/jp2', 'image/jpx', 'image/jpm', 'video/mj2',
    
        // JPEG XL
        'image/jxl',
    
        // JPEG XR
        'image/vnd.ms-photo',
    
        // GIF87
        'image/gif',
    
        // APNG
        'image/apng',
    
        // DOC/DOCX
        'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    
        // XLS/XLSX
        'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    
        // PPT/PPTX
        'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    
        // PostScript
        'application/postscript', 'application/eps', 'application/x-eps', 'image/eps', 'image/x-eps',
    
        // Text
        'text/plain',
    
        // JSON
        'application/json',
    
        // XML
        'application/xml', 'text/xml',

        // HTML
        'text/html',
    
        // ZIP
        'application/zip', 'application/x-zip-compressed',
    
        // Others
        'application/octet-stream', 'binary/octet-stream'

    ];

    private const TRANSPARENT_FORMATS = [

        // PNG
        'png', 'png00', 'png24', 'png32', 'png48', 'png64', 'png8',

        // GIF
        'gif', 'gif87',

        // WebP
        'webp',

        // TIFF
        'tiff', 'tiff64',

        // AVIF
        'avif',

        // HEIC
        'heic',

        // BMP (in some implementations)
        'bmp', 'bmp2', 'bmp3',

        // ICO
        'ico', 'icon',

        // TGA
        'tga',

        // SVG
        'svg',

        // APNG
        'apng',

        // EXR
        'exr',
        
        // PSD
        'psd'

    ];

    private const PAGE_SIZES = [

        // Series A
        'a0' => ['width' => 2384, 'height' => 3370],
        'a1' => ['width' => 1684, 'height' => 2384],
        'a2' => ['width' => 1191, 'height' => 1684],
        'a3' => ['width' => 842, 'height' => 1191],
        'a4' => ['width' => 595, 'height' => 842],
        'a5' => ['width' => 420, 'height' => 595],
        'a6' => ['width' => 298, 'height' => 420],
        'a7' => ['width' => 210, 'height' => 298],
        'a8' => ['width' => 147, 'height' => 210],
        'a9' => ['width' => 105, 'height' => 147],
        'a10' => ['width' => 74, 'height' => 105],
    
        // Series B
        'b0' => ['width' => 2835, 'height' => 4008],
        'b1' => ['width' => 2004, 'height' => 2835],
        'b2' => ['width' => 1417, 'height' => 2004],
        'b3' => ['width' => 1001, 'height' => 1417],
        'b4' => ['width' => 709, 'height' => 1001],
        'b5' => ['width' => 499, 'height' => 709],
        'b6' => ['width' => 354, 'height' => 499],
        'b7' => ['width' => 249, 'height' => 354],
        'b8' => ['width' => 176, 'height' => 249],
        'b9' => ['width' => 125, 'height' => 176],
        'b10' => ['width' => 88, 'height' => 125],
    
        // Series C
        'c0' => ['width' => 2599, 'height' => 3677],
        'c1' => ['width' => 1837, 'height' => 2599],
        'c2' => ['width' => 1298, 'height' => 1837],
        'c3' => ['width' => 918, 'height' => 1298],
        'c4' => ['width' => 649, 'height' => 918],
        'c5' => ['width' => 459, 'height' => 649],
        'c6' => ['width' => 323, 'height' => 459],
        'c7' => ['width' => 230, 'height' => 323],
        'c8' => ['width' => 162, 'height' => 230],
        'c9' => ['width' => 113, 'height' => 162],
        'c10' => ['width' => 79, 'height' => 113],
    
        // North American formats
        'letter' => ['width' => 612, 'height' => 792],
        'legal' => ['width' => 612, 'height' => 1008],
        'tabloid' => ['width' => 792, 'height' => 1224],
        'ledger' => ['width' => 1224, 'height' => 792],
    
        // Other formats
        'executive' => ['width' => 522, 'height' => 756],
        'folio' => ['width' => 612, 'height' => 936],
        'quarto' => ['width' => 609, 'height' => 779]

    ];

    private const REGEX_SPACE_UNI = '/[\s\p{Z}]+/gu';

    /**
     * __construct. It's possible to define some vars used in the convert function by passing an array as a parameter,
     * with the key name as the var name.
     * Available vars: library, strict, brightness, format, destination, filename, quality, delete, background.
     * In case of doubt, follow the link to see documentation:
     * https://github.com/pedrohrigolin/Img-Converter-PHP
     *
     * @author    Pedro Rigolin
     * @since    v0.0.1     September, 2024
     * @version    v1.0.0    Thursday, March 13th, 2025.
     * @access    public
     * @param    array|null    $config    Default: null
     * @return    void
     * @link https://github.com/pedrohrigolin/Img-Converter-PHP
     */
    public function __construct( array|null $config = null ) {

        if ( ! extension_loaded('gd') && ! extension_loaded('imagick') ) {

            $this->error['msg'] = 'Error message: Image manipulation library (Imagick or GD Image) not available!';
            
            $this->error['etype'] = 'Error type: No image manipulation library available!';
            
            $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

            throw new RuntimeException("Image manipulation library (Imagick or GD Image) not available!");

        }

        // Resetting the error message.
        foreach ( $this->error as $index => $key ) { $this->error[$index] = ''; }

        if ($config !== null) {

            if ( ! is_array($config) ) {

                $this->error['msg'] = 'Error message: The passed parameter must be null or an array!';
                
                $this->error['etype'] = 'Error type: Incorrect type.';
                
                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                throw new RuntimeException("The passed parameter must be null or an array!");

            }

            $config = array_change_key_case($config, CASE_LOWER);

            foreach ($config as $item => $value) {

                if ( array_key_exists( $item, $this->params ) ) {

                    $this->params[$item] = $value;

                }

            }

            if ( isset( $config['strict'] ) ) {

                if ( $config['strict'] === false || $config['strict'] === true ) {

                    $this->strict = $config['strict'];

                } 
                else {

                    $this->error['msg'] = 'Error message: The strict value must be true or false!';

                    $this->error['etype'] = 'Error type: Incorrect strict value.';

                    $this->error['eline'] = 'Error line: ' . (__LINE__ - 6);

                    throw new RuntimeException("The strict value must be true or false!");

                }

            }

            if ( isset( $config['brightness'] ) ) {

                if ( is_numeric( $config['brightness'] ) ) {

                    $this->brightness = floatval($config['brightness']);

                } 
                else {

                    $this->error['msg'] = 'Error message: The brightness value must be numeric!';

                    $this->error['etype'] = 'Error type: Incorrect brightness value.';

                    $this->error['eline'] = 'Error line: ' . (__LINE__ - 6);

                    throw new RuntimeException("The brightness value must be numeric!");

                }

            }

            if (isset($config['library'])) {

                if ( $config['library'] === null ) {

                    $this->library = null;

                } 
                else if ( strtolower( $config['library'] ) !== 'gd' && strtolower( $config['library'] ) !== 'imagick' ) {

                    $this->error['msg'] = 'Error message: Incorrect library name!';

                    $this->error['etype'] = 'Error type: Incorrect name.';

                    $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                    throw new RuntimeException("Incorrect library name!");

                } 
                else {

                    $this->library = strtolower( $config['library'] );

                }

            }

        }

    }

    private function realpath( string $path ): string {

        $path = preg_replace( self::REGEX_SPACE_UNI, '', $path );

        $os = strtoupper( substr( PHP_OS, 0, 3 ) );

        if( $os === 'WIN' ){
            
            $regex = '/^\/+|.+?\K\/+|\/+$/m';

            $path = preg_replace($regex, '\\', $path);

        } 
        else{
            
            $regex = '/^\\\\+|.+?\K\\\\+|\\\\$/m';

            $path = preg_replace($regex, '/', $path);

        }

        return $path;

    }

    /**
     * Initialize. It's possible to define some vars used in the convert function with this method.
     * Available vars: library, strict, brightness, format, destination, filename, quality, delete, background.
     * In case of doubt, follow the link to see documentation:
     * https://github.com/pedrohrigolin/Img-Converter-PHP
     *
     * @author    Pedro Rigolin
     * @since    v0.0.1     September, 2024
     * @version    v1.0.0    Thursday, March 13th, 2025.
     * @param    array    $config    
     * @return    bool
     * @link https://github.com/pedrohrigolin/Img-Converter-PHP
     */
    public function initialize( array $config ): bool {

        // Resetting the chosen library and used library.
        $this->getLibs['chosenLibrary'] = '';
        $this->getLibs['usedLibrary'] = '';

        // Resetting the error message.
        foreach ($this->error as $index => $key) { $this->error[$index] = ''; }

        $config = array_change_key_case($config, CASE_LOWER);

        foreach ($config as $item => $value) {

            if ( array_key_exists($item, $this->params) ) {

                $this->params[$item] = $value;

            }

        }

        if ( isset( $config['strict'] ) ) {

            if ( $config['strict'] === false || $config['strict'] === true ) {

                $this->strict = $config['strict'];

            } 
            else {

                $this->error['msg'] = 'Error message: The strict value must be true or false!';

                $this->error['etype'] = 'Error type: Incorrect strict value.';

                $this->error['eline'] = 'Error line: ' . (__LINE__ - 6);

                throw new RuntimeException("The strict value must be true or false!");

            }

        }

        if ( isset ($config['brightness'] ) ) {

            if ( is_numeric( $config['brightness'] ) ) {

                $this->brightness = floatval($config['brightness']);

            } 
            else {

                $this->error['msg'] = 'Error message: The brightness value must be numeric!';

                $this->error['etype'] = 'Error type: Incorrect brightness value.';

                $this->error['eline'] = 'Error line: ' . (__LINE__ - 6);

                throw new RuntimeException("The brightness value must be numeric!");

            }
        }

        if ( isset( $config['library'] ) ) {

            if ( $config['library'] === null ) {

                $this->library = null;

            } 
            else if ( strtolower($config['library']) !== 'gd' && strtolower($config['library']) !== 'imagick' ) {

                $this->error['msg'] = 'Error message: Incorrect library name!';

                $this->error['etype'] = 'Error type: Incorrect name.';

                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                throw new RuntimeException("Incorrect library name!");

            } 
            else {

                $this->library = strtolower( $config['library'] );

            }

        }

        return true;

    }

    /**
     * Converts an image.
     * The second parameter is mandatory unless it has been defined by the initialize function,
     * $Imgconverter->initialize($config).
     * In case of doubt, follow the link to see documentation:
     * https://github.com/pedrohrigolin/Img-Converter-PHP
     *
     * @author    Pedro Rigolin
     * @param    string|array  $origin        Path or array containing the image (blob or base64).
     * @param    null|string $format        Default: false
     * @param    null|string  $filename        Default: false
     * @param    null|string|array  $destination        Default: false
     * @param    integer    $quality        Default: 100
     * @param    boolean    $delete        Default: false
     * @param    string     $background    Default: '' 
     * @return    bool|string
     * @link https://github.com/pedrohrigolin/Img-Converter-PHP
     */
    public function convert(
        
        string|array $origin, 
        null|string $format = null, 
        null|string $filename = null, 
        null|string|array $destination = null, 
        int $quality = 100, 
        bool $delete = false, 
        string $background = ''
    
    ): bool|array {

        // Verifica se o Garbage Collection está ativo
        $gcWasEnabled = gc_enabled();

        // Ativa o Garbage Collection se estiver desativado
        if ( ! $gcWasEnabled ) {
            
            gc_enable();

        }

        $this->brightness = max( 0, min( 255, $this->brightness ) );
        
        // ??: Pq "1" ou ""?
        if ($format === "1" || $format === "") {

            // Restaura o estado original do Garbage Collection
            if ( ! $gcWasEnabled ) gc_disable();

            throw new InvalidArgumentException("The second parameter \$format must be of type string or null.");

        }

        if ($format === null) {

            if ( empty( $this->params['format'] ) ) {

                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();

                throw new InvalidArgumentException("The second parameter \$format is mandatory.");

            } 
            else {

                $format = $this->params['format'];

            }

        }
        
        $params = array_filter(get_defined_vars(), fn($param) => is_string($param) && strpos($param, 'origin') === false && strpos($param, 'format') === false, ARRAY_FILTER_USE_KEY);
        
        foreach ($params as $key => $value) {

            if ( is_string($value) && $key !== 'filename' && $key !== 'background' ) {

                // ?? Pq "1" ou ""?
                if ($value === "1" || $value === "") {

                    // Restaura o estado original do Garbage Collection
                    if ( ! $gcWasEnabled ) gc_disable();

                    throw new InvalidArgumentException("The parameter \$$key must be of type string or null.");

                }

            }

            if ( ! empty( $this->params[$key] ) ) {

                $name = $key;

                $$name = $this->params[$key];

            }

        }
        // Liberando memória.
        unset($params);
        unset($key);
        unset($value);
        unset($name);
        gc_collect_cycles();
        
        // Resetting the error message.
        foreach ($this->error as $index => $key) { $this->error[$index] = ''; }

        $this->filename = null;

        // Library detection
        if ( $this->library === null ) {

            if ( extension_loaded('imagick') && extension_loaded('gd') ) {

                $this->library = 'imagick';

            } 
            else if ( extension_loaded('imagick') ) {

                $this->library = 'imagick';

            } 
            else if ( extension_loaded('gd') ) {

                $this->library = 'gd';

            } 
            else {

                $this->error['msg'] = 'Error message: Image manipulation library (Imagick or GD Image) not available!';

                $this->error['etype'] = 'Error type: No image manipulation library available!';

                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();

                throw new RuntimeException("Image manipulation library (Imagick or GD Image) not available!");

            }

            $this->error['libraryu'] = 'Used library: ' . ucfirst($this->library);

        } 
        else {

            if ( $this->library === 'gd' && !extension_loaded('gd') ) {
                
                $this->error['msg'] = 'Error message: GD Image library not available! Try to use Imagick library.';
                
                $this->error['etype'] = 'Error type: Image manipulation library (GD Image) not available!';
                
                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);
                
                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();
                
                throw new RuntimeException("GD Image library not available! Try to use Imagick library.");

            } 
            else if ( $this->library === 'imagick' && !extension_loaded('imagick') ) {

                $this->error['msg'] = 'Error message: Imagick library not available! Try to use GD Image library.';

                $this->error['etype'] = 'Error type: Image manipulation library (Imagick) not available!';

                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();

                throw new RuntimeException("Imagick library not available! Try to use GD Image library.");


            } 
            else if ( $this->library !== 'gd' && $this->library !== 'imagick' ) {

                $this->error['msg'] = 'Error message: Incorrect library name!';

                $this->error['etype'] = 'Error type: Incorrect name.';

                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();

                throw new RuntimeException("Incorrect library name!");

            }

            $this->error['libraryc'] = 'Chosen library: ' . ucfirst($this->library);

        }

        $format = strtolower($format);

        $formatconversion = self::FORMATS;

        $mimetypes = self::MIME_TYPES;
        
        // Getting the formats supported by the gd extension.
        if ( extension_loaded('gd') ) {

            $gdformats = [

                'read' => [
                    0 => function_exists('imagecreatefrompng') ? 'png' : '',
                    1 => function_exists('imagecreatefromjpeg') ? 'jpg' : '',
                    2 => function_exists('imagecreatefromwebp') ? 'webp' : '',
                    3 => function_exists('imagecreatefromavif') ? 'avif' : '',
                    4 => function_exists('imagecreatefromgif') ? 'gif' : '',
                ],

                'create' => [
                    0 => function_exists('imagepng') ? 'png' : '',
                    1 => function_exists('imagejpeg') ? 'jpg' : '',
                    2 => function_exists('imagewebp') ? 'webp' : '',
                    3 => function_exists('imageavif') ? 'avif' : '',
                    4 => function_exists('imagegif') ? 'gif' : '',
                ],

            ];

        }
        
        // Getting the formats supported by Imagick, if the extension is available.
        if ( extension_loaded('imagick') ) {

            $imformats = new Imagick();

            $imagickformats = $imformats->queryFormats();

            $imformats->clear();

            $imformats->destroy();

            unset($imformats);

            gc_collect_cycles();

        }

        // Adding a message in case of an error.
        $this->error['quality'] = 'Conversion quality: ' . $quality;

        $this->error['delete'] = ($delete === false) ? 'Delete original file: FALSE' : 'Delete original file: TRUE';

        $this->error['background'] = ($background === '') ? '' : 'Background color: ' . trim($background);

        // Adding the conversion format in case of an error.
        $this->error['format'] = 'Conversion format: ' . $format;

        if ( ! function_exists('mime_content_type') ) {

            // Restaura o estado original do Garbage Collection
            if ( ! $gcWasEnabled ) gc_disable();

            throw new RuntimeException("mime_content_type function is not available.");

        }
        
        if ( is_array($origin) ) {

            $origin = array_change_key_case($origin, CASE_LOWER);

            if ( array_key_exists('blob', $origin) || array_key_exists('base64', $origin) ) {

                if ( array_key_exists('base64', $origin) ) {

                    $this->error['origin'] = 'Original file: Base64';

                    $origin['base64'] = base64_decode($origin['base64']);

                    if ($origin['base64'] === false) {

                        // Restaura o estado original do Garbage Collection
                        if ( ! $gcWasEnabled ) gc_disable();

                        throw new InvalidArgumentException("Invalid base64 string.");

                    }

                    $tempfile = tmpfile();

                    try {

                        fwrite($tempfile, $origin['base64']);

                        // Checking if the file format is accepted.
                        if ( ! in_array( mime_content_type($tempfile), $mimetypes ) ) {

                            $this->error['msg'] = 'Error message: The original file format is not accepted!';

                            $this->error['etype'] = 'Error type: File format not accepted!';

                            $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                            // Restaura o estado original do Garbage Collection
                            if ( ! $gcWasEnabled ) gc_disable();

                            throw new RuntimeException("The original file format is not accepted!");

                        }

                        // Adding the original file format in case of an error.
                        $this->error['mime_type'] = 'Original file format: ' . mime_content_type($tempfile);

                        //Used by Gd Image.
                        if (mime_content_type($tempfile) === 'image/jpeg' || mime_content_type($tempfile) === 'image/pjpeg' || mime_content_type($tempfile) === 'image/jp2' || mime_content_type($tempfile) === 'image/jpx' || mime_content_type($tempfile) === 'image/jpm' || mime_content_type($tempfile) === 'video/mj2' || mime_content_type($tempfile) === 'image/jxl' || mime_content_type($tempfile) === 'image/vnd.ms-photo') {
                        
                            $mime = 'jpg';
                        
                        }
                        else if (mime_content_type($tempfile) === 'image/png' || mime_content_type($tempfile) === 'image/x-png' || mime_content_type($tempfile) === 'image/apng') {
                        
                            $mime = 'png';
                        
                        }
                        else if (mime_content_type($tempfile) === 'image/webp') {
                        
                            $mime = 'webp';
                        
                        }
                        else if (mime_content_type($tempfile) === 'image/avif') {
                        
                            $mime = 'avif';
                        
                        }
                        else if (mime_content_type($tempfile) === 'image/gif') {

                            $mime = 'gif';

                        }

                    } 
                    finally {

                        fclose($tempfile);

                        // Liberando memória.
                        unset($tempfile);

                        gc_collect_cycles();

                    }

                } 
                else {

                    $this->error['origin'] = 'Original file: Blob';

                    $tempfile = tmpfile();

                    try {

                        fwrite($tempfile, $origin['blob']);

                        // Checking if the file format is accepted.
                        if ( ! in_array( mime_content_type($tempfile), $mimetypes ) ) {

                            $this->error['msg'] = 'Error message: The original file format is not accepted!';

                            $this->error['etype'] = 'Error type: File format not accepted!';

                            $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                            // Restaura o estado original do Garbage Collection
                            if ( ! $gcWasEnabled ) gc_disable();

                            throw new RuntimeException("The original file format is not accepted!");

                        }

                        // Adding the original file format in case of an error.
                        $this->error['mime_type'] = 'Original file format: ' . mime_content_type($tempfile);

                        //Used by Gd Image.
                        if (mime_content_type($tempfile) === 'image/jpeg' || mime_content_type($tempfile) === 'image/pjpeg' || mime_content_type($tempfile) === 'image/jp2' || mime_content_type($tempfile) === 'image/jpx' || mime_content_type($tempfile) === 'image/jpm' || mime_content_type($tempfile) === 'video/mj2' || mime_content_type($tempfile) === 'image/jxl' || mime_content_type($tempfile) === 'image/vnd.ms-photo') {
                        
                            $mime = 'jpg';
                        
                        }
                        else if (mime_content_type($tempfile) === 'image/png' || mime_content_type($tempfile) === 'image/x-png' || mime_content_type($tempfile) === 'image/apng') {
                        
                            $mime = 'png';
                        
                        }
                        else if (mime_content_type($tempfile) === 'image/webp') {
                        
                            $mime = 'webp';
                        
                        }
                        else if (mime_content_type($tempfile) === 'image/avif') {
                        
                            $mime = 'avif';
                        
                        }
                        else if (mime_content_type($tempfile) === 'image/gif') {

                            $mime = 'gif';

                        }

                    } 
                    finally {

                        fclose($tempfile);

                        // Liberando memória.
                        unset($tempfile);

                        gc_collect_cycles();
                    }

                }

            } 
            else {

                $this->error['msg'] = 'Error message: The array provided in the first parameter does not contain the blob or base64 key!';
                
                $this->error['etype'] = 'Error type: Invalid array!';

                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();
               
                throw new RuntimeException("The array provided in the first parameter does not contain the blob or base64 key!");
            
            }
            
        }
        else {

            $origin = $this->realpath($origin);

            $this->error['origin'] = 'Original file: ' . $origin;

            // Checking if the file exists.
            if ( ! file_exists($origin) && is_string($origin) ) {

                $this->error['msg'] = 'Error message: The specified file does not exist!';
                
                $this->error['etype'] = 'Error type: File not found!';
                
                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);
                
                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();
                
                throw new RuntimeException("The specified file does not exist!");

            }

            // Adding the original file format in case of an error.
            $this->error['mime_type'] = 'Original file format: ' . mime_content_type($origin);

            // Checking if the file format is accepted.
            if ( ! in_array( mime_content_type($origin), $mimetypes ) ) {

                $this->error['msg'] = 'Error message: The original file format is not accepted!';

                $this->error['etype'] = 'Error type: File format not accepted!';

                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();

                throw new RuntimeException("The original file format is not accepted!");

            }

            $mime = pathinfo($origin, PATHINFO_EXTENSION);

        }

        // Liberando memória.
        unset($mimetypes);
        
        gc_collect_cycles();
        
        // Checking if the conversion format is accepted.
        if ( ! in_array( $format, array_keys($formatconversion) ) ) {

            $this->error['msg'] = 'Error message: The specified conversion format is not accepted!';
            
            $this->error['etype'] = 'Error type: Conversion format not accepted!';
            
            $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

            // Restaura o estado original do Garbage Collection
            if ( ! $gcWasEnabled ) gc_disable();
            
            throw new RuntimeException("The specified conversion format is not accepted!");

        }

        // Checking if the destination directory was specified. If not, gets the directory of the original file.
        if ($destination === null && is_string($origin)) {

            $destination = dirname($origin, 1);
        
        }
        
        if ( is_string($destination) ) {

            $destination = $this->realpath($destination);

            // Checking if the destination directory includes the file name.
            if (strrpos($destination, '.' . $formatconversion[$format]) !== false) {

                // If it does, gets the file name, saves it in a variable, and separates the directory from the file name.
                $length = strlen($destination);
                
                strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? $last = strrpos($destination, '\\') : $last = strrpos($destination, '/');
                
                $filename = substr($destination, $last + 1, $length);

                $destination = substr($destination, 0, $last);

            }

            // If the destination directory does not exist, creates a new directory with the specified destination directory name.
            if ( ! file_exists($destination) ) {

                mkdir($destination, 0777);

                // Modifies permissions.
                chmod($destination, 0777);

            }

            // If the specified destination directory does not have a / at the end, adds / at the end.
            $length = strlen($destination);

            strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? $last = strrpos($destination, '\\') : $last = strrpos($destination, '/');

            if ( $last !== ($length - 1) ) {

                strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? $destination = $destination . '\\' : $destination = $destination . '/';
            
            }

            if ( $filename === null && is_string($origin) ) {

                // If no name was specified, gets the original file name with the extension.
                $length = strlen($origin);
                
                strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? $last = strrpos($origin, '\\') : $last = strrpos($origin, '/');
                
                $filename = substr($origin, $last + 1, $length);

                // Getting only the original file name, without the extension.
                $last = strrpos($filename, '.');
                
                $filename = substr($filename, 0, $last);

            }
            else if ($filename === null && is_array($origin)) {

                $this->error['msg'] = 'Error message: The file name was not specified!';
                
                $this->error['etype'] = 'Error type: File name not specified!';
                
                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);
                
                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();

                throw new RuntimeException("The file name was not specified!");

            }
            else {

                // Getting only the file name, without the extension.
                strrpos($filename, '.') !== false ? $first = strrpos($filename, '.') : $first = strlen($filename);

                $filename = substr($filename, 0, $first);

            }

            // GETTING THE FILE NAME TO DISPLAY IN CASE OF AN ERROR.
            $this->error['filename'] = 'Chosen name for the converted file: ' . $filename . '.' . $formatconversion[$format];

            $this->filename['filename'] = $filename.'.' . $formatconversion[$format];
            $this->filename['path'] = $destination;

            $filename = $destination . $filename . '.' . $formatconversion[$format];

        }
        else if ( is_array($destination) ) {

            $destination = array_change_key_case($destination, CASE_LOWER);

            if (array_key_exists('data', $destination)) {

                if (is_string($destination['data']) && strtolower($destination['data']) !== 'blob' && strtolower($destination['data']) !== 'base64') {
                
                    if (is_array($origin)) {
                
                        if (array_key_exists('base64', $origin)) {
                        
                            $destination = array('data' => 'base64');
                        
                        }
                        else {
                        
                            $destination = array('data' => 'blob');
                        
                        }

                    }
                    else{

                        $destination = array('data' => 'blob');

                    }

                }

            }
            else {

                if (is_array($origin)) {

                    if (array_key_exists('base64', $origin)) {

                        $destination = array('data' => 'base64');

                    } 
                    else {

                        $destination = array('data' => 'blob');

                    }

                }
                else{

                    $destination = array('data' => 'blob');

                }

            }

            if($filename !== NULL){

                // Getting only the file name, without the extension.
                strrpos($filename, '.') !== false ? $first = strrpos($filename, '.') : $first = strlen($filename);

                $filename = substr($filename, 0, $first);

                $filename = $filename.'.'.$formatconversion[$format];

                $destination['filename'] = $filename;

            }

        }
        else {

            if (is_array($origin)) {

                if (array_key_exists('base64', $origin)) {

                    $destination = array('data' => 'base64');

                } 
                else {

                    $destination = array('data' => 'blob');

                }

            }

            if($filename !== NULL){

                // Getting only the file name, without the extension.
                strrpos($filename, '.') !== false ? $first = strrpos($filename, '.') : $first = strlen($filename);

                $filename = substr($filename, 0, $first);

                $filename = $filename.'.'.$formatconversion[$format];

                $destination['filename'] = $filename;

            }

        }

        // Liberando memória.
        unset($length);
        unset($first);
        unset($last);
        unset($this->realpath);
        gc_collect_cycles();
        
        // Check if the chosen library can convert the file. If cannot, check if can be used another library.
        if ($this->error['libraryc'] !== '') {

            if ($this->library === 'gd') {

                if ( ! ( extension_loaded('gd') && in_array($mime, $gdformats['read']) && in_array($formatconversion[$format], $gdformats['create']) ) ) {
                
                    if ( ! ( extension_loaded('imagick') && in_array(strtoupper($formatconversion[$format]), $imagickformats) ) ) {
                
                        $this->error['msg'] = 'Error message: Image manipulation library (Imagick or GD Image) not available!';
                
                        $this->error['etype'] = 'Error type: No image manipulation library available!';
                
                        $this->error['eline'] = 'Error line: ' . (__LINE__ - 5);
                
                        // Restaura o estado original do Garbage Collection
                        if ( ! $gcWasEnabled ) gc_disable();
                
                        throw new RuntimeException("Image manipulation library (Imagick or GD Image) not available!");
                
                    } 
                    else if ($this->strict === false) {
                    
                        $this->library = 'imagick';
                    
                        $this->error['libraryu'] = 'Used library: Imagick';
                    
                    } 
                    else {
                    
                        $this->error['msg'] = 'Error message: The Gd library cannot convert the image, try to use Imagick!';
                    
                        $this->error['etype'] = 'Error type: Cannot convert image!';
                    
                        $this->error['eline'] = 'Error line: ' . (__LINE__ - 8);
                    
                        // Restaura o estado original do Garbage Collection
                    
                        if ( ! $gcWasEnabled ) gc_disable();
                    
                        throw new RuntimeException("The Gd library cannot convert the image, try to use Imagick!");
                    
                    }

                }

            } 
            else {
            
                if ( ! ( extension_loaded('imagick') && in_array(strtoupper($formatconversion[$format]), $imagickformats) ) ) {
            
                    if ( ! ( extension_loaded('gd') && in_array($mime, $gdformats['read']) && in_array($formatconversion[$format], $gdformats['create']) ) ) {
            
                        $this->error['msg'] = 'Error message: Image manipulation library (Imagick or GD Image) not available!';
            
                        $this->error['etype'] = 'Error type: No image manipulation library available!';
            
                        $this->error['eline'] = 'Error line: ' . (__LINE__ - 5);
            
                        // Restaura o estado original do Garbage Collection
                        if ( ! $gcWasEnabled ) gc_disable();
            
                        throw new RuntimeException("Image manipulation library (Imagick or GD Image) not available!");
            
                    } 
                    else if ($this->strict === false) {
                    
                        $this->library = 'gd';
                    
                        $this->error['libraryu'] = 'Used library: Gd';
                    
                    } 
                    else {
                    
                        $this->error['msg'] = 'Error message: The Imagick library cannot convert the image, try to use Gd!';
                    
                        $this->error['etype'] = 'Error type: Cannot convert image!';
                    
                        $this->error['eline'] = 'Error line: ' . (__LINE__ - 8);
                    
                        // Restaura o estado original do Garbage Collection
                        if ( ! $gcWasEnabled ) gc_disable();
                    
                        throw new RuntimeException("The Imagick library cannot convert the image, try to use Gd!");
                    
                    }

                }

            }

        }

        // Function hueToRgb as an anonymous function
        $hueToRgb = function($p, $q, $t) {

            if ($t < 0) $t += 1;

            if ($t > 1) $t -= 1;

            if ($t < 1/6) return $p + ($q - $p) * 6 * $t;

            if ($t < 1/2) return $q;

            if ($t < 2/3) return $p + ($q - $p) * (2/3 - $t) * 6;

            return $p;

        };

        // Function hslToRgb as an anonymous function
        $hslToRgb = function($h, $s, $l) use (&$hueToRgb) {

            $h /= 360;
            $s /= 100;
            $l /= 100;

            if ($s == 0) {

                $r = $g = $b = $l * 255;
            
            } 
            else {
            
                $q = $l < 0.5 ? $l * (1 + $s) : $l + $s - $l * $s;
            
                $p = 2 * $l - $q;

            
                $r = $hueToRgb($p, $q, $h + 1/3);
            
                $g = $hueToRgb($p, $q, $h);
            
                $b = $hueToRgb($p, $q, $h - 1/3);
            
            }

            return [round($r * 255), round($g * 255), round($b * 255)];
        
        };

        // Function hexToRgb as an anonymous function
        $hexToRgb = function($hex) {

            $hex = str_replace('#', '', $hex);

            if (strlen($hex) == 3) {
            
                $r = hexdec( substr($hex, 0, 1) . substr($hex, 0, 1) );
            
                $g = hexdec( substr($hex, 1, 1) . substr($hex, 1, 1) );
            
                $b = hexdec( substr($hex, 2, 1) . substr($hex, 2, 1) );
            
            }
            else {
            
                $r = hexdec( substr($hex, 0, 2) );
            
                $g = hexdec( substr($hex, 2, 2) );
            
                $b = hexdec( substr($hex, 4, 2) );
            
            }

            return [$r, $g, $b];
        
        };

        // Function cssColorToRgb as an anonymous function
        $cssColorToRgb = function($color) use (&$hexToRgb, &$hslToRgb) {

            // Remove spaces and convert to lowercase
            $color = strtolower( trim($color) );

            // Check if the color is a CSS color name
            $cssColors = [
                'aliceblue' => [240, 248, 255],
                'antiquewhite' => [250, 235, 215],
                'aqua' => [0, 255, 255],
                'aquamarine' => [127, 255, 212],
                'azure' => [240, 255, 255],
                'beige' => [245, 245, 220],
                'bisque' => [255, 228, 196],
                'black' => [0, 0, 0],
                'blanchedalmond' => [255, 235, 205],
                'blue' => [0, 0, 255],
                'blueviolet' => [138, 43, 226],
                'brown' => [165, 42, 42],
                'burlywood' => [222, 184, 135],
                'cadetblue' => [95, 158, 160],
                'chartreuse' => [127, 255, 0],
                'chocolate' => [210, 105, 30],
                'coral' => [255, 127, 80],
                'cornflowerblue' => [100, 149, 237],
                'cornsilk' => [255, 248, 220],
                'crimson' => [220, 20, 60],
                'cyan' => [0, 255, 255],
                'darkblue' => [0, 0, 139],
                'darkcyan' => [0, 139, 139],
                'darkgoldenrod' => [184, 134, 11],
                'darkgray' => [169, 169, 169],
                'darkgreen' => [0, 100, 0],
                'darkgrey' => [169, 169, 169],
                'darkkhaki' => [189, 183, 107],
                'darkmagenta' => [139, 0, 139],
                'darkolivegreen' => [85, 107, 47],
                'darkorange' => [255, 140, 0],
                'darkorchid' => [153, 50, 204],
                'darkred' => [139, 0, 0],
                'darksalmon' => [233, 150, 122],
                'darkseagreen' => [143, 188, 143],
                'darkslateblue' => [72, 61, 139],
                'darkslategray' => [47, 79, 79],
                'darkslategrey' => [47, 79, 79],
                'darkturquoise' => [0, 206, 209],
                'darkviolet' => [148, 0, 211],
                'deeppink' => [255, 20, 147],
                'deepskyblue' => [0, 191, 255],
                'dimgray' => [105, 105, 105],
                'dimgrey' => [105, 105, 105],
                'dodgerblue' => [30, 144, 255],
                'firebrick' => [178, 34, 34],
                'floralwhite' => [255, 250, 240],
                'forestgreen' => [34, 139, 34],
                'fuchsia' => [255, 0, 255],
                'gainsboro' => [220, 220, 220],
                'ghostwhite' => [248, 248, 255],
                'gold' => [255, 215, 0],
                'goldenrod' => [218, 165, 32],
                'gray' => [128, 128, 128],
                'green' => [0, 128, 0],
                'greenyellow' => [173, 255, 47],
                'grey' => [128, 128, 128],
                'honeydew' => [240, 255, 240],
                'hotpink' => [255, 105, 180],
                'indianred' => [205, 92, 92],
                'indigo' => [75, 0, 130],
                'ivory' => [255, 255, 240],
                'khaki' => [240, 230, 140],
                'lavender' => [230, 230, 250],
                'lavenderblush' => [255, 240, 245],
                'lawngreen' => [124, 252, 0],
                'lemonchiffon' => [255, 250, 205],
                'lightblue' => [173, 216, 230],
                'lightcoral' => [240, 128, 128],
                'lightcyan' => [224, 255, 255],
                'lightgoldenrodyellow' => [250, 250, 210],
                'lightgray' => [211, 211, 211],
                'lightgreen' => [144, 238, 144],
                'lightgrey' => [211, 211, 211],
                'lightpink' => [255, 182, 193],
                'lightsalmon' => [255, 160, 122],
                'lightseagreen' => [32, 178, 170],
                'lightskyblue' => [135, 206, 250],
                'lightslategray' => [119, 136, 153],
                'lightslategrey' => [119, 136, 153],
                'lightsteelblue' => [176, 196, 222],
                'lightyellow' => [255, 255, 224],
                'lime' => [0, 255, 0],
                'limegreen' => [50, 205, 50],
                'linen' => [250, 240, 230],
                'magenta' => [255, 0, 255],
                'maroon' => [128, 0, 0],
                'mediumaquamarine' => [102, 205, 170],
                'mediumblue' => [0, 0, 205],
                'mediumorchid' => [186, 85, 211],
                'mediumpurple' => [147, 112, 219],
                'mediumseagreen' => [60, 179, 113],
                'mediumslateblue' => [123, 104, 238],
                'mediumspringgreen' => [0, 250, 154],
                'mediumturquoise' => [72, 209, 204],
                'mediumvioletred' => [199, 21, 133],
                'midnightblue' => [25, 25, 112],
                'mintcream' => [245, 255, 250],
                'mistyrose' => [255, 228, 225],
                'moccasin' => [255, 228, 181],
                'navajowhite' => [255, 222, 173],
                'navy' => [0, 0, 128],
                'oldlace' => [253, 245, 230],
                'olive' => [128, 128, 0],
                'olivedrab' => [107, 142, 35],
                'orange' => [255, 165, 0],
                'orangered' => [255, 69, 0],
                'orchid' => [218, 112, 214],
                'palegoldenrod' => [238, 232, 170],
                'palegreen' => [152, 251, 152],
                'paleturquoise' => [175, 238, 238],
                'palevioletred' => [219, 112, 147],
                'papayawhip' => [255, 239, 213],
                'peachpuff' => [255, 218, 185],
                'peru' => [205, 133, 63],
                'pink' => [255, 192, 203],
                'plum' => [221, 160, 221],
                'powderblue' => [176, 224, 230],
                'purple' => [128, 0, 128],
                'rebeccapurple' => [102, 51, 153],
                'red' => [255, 0, 0],
                'rosybrown' => [188, 143, 143],
                'royalblue' => [65, 105, 225],
                'saddlebrown' => [139, 69, 19],
                'salmon' => [250, 128, 114],
                'sandybrown' => [244, 164, 96],
                'seagreen' => [46, 139, 87],
                'seashell' => [255, 245, 238],
                'sienna' => [160, 82, 45],
                'silver' => [192, 192, 192],
                'skyblue' => [135, 206, 235],
                'slateblue' => [106, 90, 205],
                'slategray' => [112, 128, 144],
                'slategrey' => [112, 128, 144],
                'snow' => [255, 250, 250],
                'springgreen' => [0, 255, 127],
                'steelblue' => [70, 130, 180],
                'tan' => [210, 180, 140],
                'teal' => [0, 128, 128],
                'thistle' => [216, 191, 216],
                'tomato' => [255, 99, 71],
                'turquoise' => [64, 224, 208],
                'violet' => [238, 130, 238],
                'wheat' => [245, 222, 179],
                'white' => [255, 255, 255],
                'whitesmoke' => [245, 245, 245],
                'yellow' => [255, 255, 0],
                'yellowgreen' => [154, 205, 50],
            ];

            if ( isset($cssColors[$color]) )
                return $cssColors[$color];

            // Check if the color is hexadecimal
            if ( preg_match('/^#([a-f0-9]{3}){1,2}$/i', $color) )
                return $hexToRgb($color);

            // Check if the color is RGB or RGBA
            if ( preg_match('/^rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*(,\s*[\d\.]+)?\s*\)$/i', $color, $matches) )
                return [(int)$matches[1], (int)$matches[2], (int)$matches[3]];

            // Check if the color is HSL or HSLA
            if ( preg_match('/^hsla?\(\s*(\d+)\s*,\s*(\d+)%\s*,\s*(\d+)%\s*(,\s*[\d\.]+)?\s*\)$/i', $color, $matches) )
                return $hslToRgb($matches[1], $matches[2], $matches[3]);

            // If the color is not recognized, return black as default
            return [0, 0, 0];

        };

        // Executes the conversion to the desired format.
        if ( $this->library === 'imagick' && in_array( strtoupper($formatconversion[$format]), $imagickformats ) ) {
            
            unset($imagickformats);
            gc_collect_cycles();
            
            $quality = max( 1, min(100, $quality) ); // Ensure quality is between 1 and 100

            $image = new Imagick();

            try {

                if ( is_array($origin) ) {
                
                    if ( array_key_exists('base64', $origin) ) {
                
                        $image->readImageBlob( $origin['base64'] );
                
                    }
                    else {
                
                        $image->readImageBlob( $origin['blob'] );
                
                    }
                
                }
                else {
                
                    $image->readImage($origin);
                
                }

                if ( ! in_array($formatconversion[$format], self::TRANSPARENT_FORMATS) ) {
                    
                    if ( $image->getImageAlphaChannel() || $formatconversion[$format] === 'pdf' ) {

                        $background === '' ?: $background = $cssColorToRgb($background);

                        $background === '' ?: $background = 'rgb(' . implode(',', $background) . ')';

                        if ( $background !== '' && class_exists('ImagickPixel') ) {

                            $imPixel = new ImagickPixel();
                        
                        }

                        if ( isset($imPixel) && $imPixel->setColor($background) ) {

                            $background = $imPixel;
                        
                        }

                        // Liberando memória.
                        unset($cssColorToRgb);
                        unset($hexToRgb);
                        unset($hslToRgb);
                        unset($hueToRgb);
                        gc_collect_cycles();
                        
                        if ($background === '') {

                            $this->error['background'] = '';

                            // Reduz o tamanho para diminuir o tempo de processamento.
                            $imageResize = clone $image;

                            $imageResize->adaptiveResizeImage(100, 100, true);

                            // Obtém as dimensões da imagem
                            $width = $imageResize->getImageWidth();

                            $height = $imageResize->getImageHeight();

                            // Array para contar a frequência de cada cor
                            $colorCount = [];

                            // Itera sobre cada pixel da imagem
                            for ($x = 0; $x < $width; $x++) {

                                for ($y = 0; $y < $height; $y++) {

                                    // Obtém a cor do pixel na posição (x, y)
                                    $pixel = $imageResize->getImagePixelColor($x, $y);

                                    $color = $pixel->getColor();

                                    // Ignora pixels totalmente transparentes
                                    if ($color['a'] === 0) continue;

                                    // Converte a cor para uma string hexadecimal
                                    $colorString = sprintf(
                                        "%02x%02x%02x",
                                        $color['r'], // Red
                                        $color['g'], // Green
                                        $color['b']  // Blue
                                    );

                                    // Conta a frequência de cada cor
                                    if ( ! isset( $colorCount[$colorString] ) )
                                        $colorCount[$colorString] = 1;
                                    else
                                        $colorCount[$colorString]++;

                                }

                            }

                            // Sorts the color count array in descending order
                            arsort($colorCount);

                            // If there are no valid colors, returns white as default
                            if ( empty($colorCount) )
                                $predominantColor = "#ffffff"; // White
                            else
                                $predominantColor = '#' . key($colorCount); // Returns the most predominant color

                            // Removes the "#" from the beginning of the hexadecimal color
                            $hexColor = ltrim($predominantColor, '#');

                            // Converts the hexadecimal color to RGB
                            $r = hexdec(substr($hexColor, 0, 2));
                            $g = hexdec(substr($hexColor, 2, 2));
                            $b = hexdec(substr($hexColor, 4, 2));

                            // Calculates the brightness using the luminosity formula
                            $brightness = (0.299 * $r + 0.587 * $g + 0.114 * $b);

                            if ($brightness > $this->brightness)
                                $background = 'rgb(0, 0, 0)';
                            else
                                $background = 'rgb(255, 255, 255)';

                            if(class_exists('ImagickPixel')){

                                $imPixel = new ImagickPixel();

                                if ( isset($imPixel) && $imPixel->setColor($background) )
                                    $background = $imPixel;

                            }

                        }

                        // Liberando memória. 
                        $imageResize->clear();
                        $imageResize->destroy();

                        unset($imageResize);   
                        unset($width);
                        unset($height);
                        unset($pixel);
                        unset($colors);
                        unset($colorString);
                        unset($colorCount);
                        unset($predominantColor);
                        unset($hexColor);
                        unset($r);
                        unset($g);
                        unset($b);
                        unset($brightness);
                        gc_collect_cycles();

                        // Gets the image dimensions
                        if($formatconversion[$format] === 'pdf') {

                            if($this->pdf['resize'] && $this->pdf['width'] > 0 && $this->pdf['height'] > 0) {

                                if($this->pdf['mode'] === 0){
                                    
                                    $image->adaptiveResizeImage(min($this->pdf['width'], $image->getImageWidth()), min($this->pdf['height'], $image->getImageHeight()), $this->pdf['bestfit']);
                                
                                }
                                else {

                                    $image->adaptiveResizeImage($this->pdf['width'], $this->pdf['height'], $this->pdf['bestfit']);
                                
                                }

                            }
                            
                            $width = max($image->getImageWidth(), $this->pdf['width']);
                            
                            $height = max($image->getImageHeight(), $this->pdf['height']);

                        }
                        else{

                            $width = $image->getImageWidth();
                            
                            $height = $image->getImageHeight();

                        }

                        // Creates a new image with the specified background
                        $newImage = new Imagick();

                        $newImage->newImage($width, $height, $background);

                        // Sets the format of the new image as PNG (to preserve transparency)
                        $newImage->setImageFormat($image->getImageFormat());

                        $x = (int) round(($newImage->getImageWidth() - $image->getImageWidth())/2);
                        $y = (int) round(($newImage->getImageHeight() - $image->getImageHeight())/2);

                        // Copies the original image to the new image, preserving transparency
                        $newImage->compositeImage($image, Imagick::COMPOSITE_DEFAULT, $x, $y);

                        // Replaces the original image with the new image
                        $image = $newImage;

                        // Liberando memória.
                        if(isset($imPixel)){

                            $imPixel->clear();
                        
                            $imPixel->destroy();
                            
                            unset($imPixel);
                        
                        }

                        unset($background);
                        unset($width);
                        unset($height);
                        gc_collect_cycles();

                        
                    }
                    else
                        $this->error['background'] = '';
                    
                }
                else
                    $this->error['background'] = '';

                $image->setFormat($formatconversion[$format]);

                $image->setCompressionQuality($quality);

                if ($formatconversion[$format] === 'pdf') {

                    if ( is_array($destination) )
                        $imageBlob = $image->getImageBlob();
                    else
                        $image->writeImage($filename);

                }
                else {

                    if ($formatconversion[$format] === 'ico') {
                    
                        if ($image->getImageHeight() > 256 || $image->getImageWidth() > 256) {

                            // Checking if the height or width is greater than the maximum of 256 allowed by the .ico format
                            // and redefining if it is greater.
                            $image->getImageHeight() > 256 ? $height = 256 : $height = $image->getImageHeight();
                            $image->getImageWidth() > 256 ? $width = 256 : $width = $image->getImageWidth();

                            // Setting the image proportion.
                            $image->getImageHeight() >= $image->getImageWidth() ? $proportion = round($image->getImageHeight() / $image->getImageWidth(), 2) : $proportion = round($image->getImageWidth() / $image->getImageHeight(), 2);

                            // Adjusting the image proportion.
                            $image->getImageHeight() >= $image->getImageWidth() ? $width = round($height / $proportion) : $height = round($width / $proportion);

                            $image->adaptiveResizeImage($width, $height, true);

                            // Liberando memória.
                            unset($height);
                            unset($width);
                            unset($proportion);
                            gc_collect_cycles();

                        }

                    }

                    $imageBlob = $image->getImageBlob();

                    if ( ! is_array($destination) ) {

                        // Saving the image.
                        file_put_contents($filename, $imageBlob);
                        
                        // Liberando memória.
                        unset($imageBlob);
                        gc_collect_cycles();

                    }

                }

            }
            finally {
                
                $image->clear();
                $image->destroy();

                unset($image);

                if (isset($newImage)) {
                    $newImage->clear();
                    $newImage->destroy();
                    unset($newImage);
                }

                gc_collect_cycles();
                
            }

        }
        else if (extension_loaded('gd') && in_array($mime, $gdformats['read']) && in_array($formatconversion[$format], $gdformats['create'])) {
            
            // Limpando a memória.
            unset($gdformats);
            gc_collect_cycles();

            if ($formatconversion[$format] === 'png') {

                // Setting the quality number for png.
                if ( ! extension_loaded('zlib') ) {

                    $quality = max(0, min(100, $quality)); // Ensure quality is between 0 and 100

                    $quality = ($quality === 0) ? 9 : round(9 - round($quality / 10));

                }
                else {

                    $quality = max(0, min(100, $quality)); // Ensure quality is between 0 and 100

                    $quality = ($quality === 0) ? 9 : round(9 - (round($quality / 10) - 1));

                    $quality = max(0, min(9, $quality)); // Ensure quality is between 0 and 9

                }

                if (is_array($origin)) {

                    if ( array_key_exists('base64', $origin) )
                        $image = imagecreatefromstring($origin['base64']);
                    else
                        $image = imagecreatefromstring($origin['blob']);

                }
                else {

                    switch (pathinfo($origin, PATHINFO_EXTENSION)) {

                        case 'png':
                            $image = imagecreatefrompng($origin);
                            break;

                        case 'gif':
                            $image = imagecreatefromgif($origin);
                            break;

                        case 'jpg':
                            $image = imagecreatefromjpeg($origin);
                            break;

                        case 'webp':
                            $image = imagecreatefromwebp($origin);
                            break;

                        case 'avif':
                            $image = imagecreatefromavif($origin);
                            break;

                    }

                }

                imagepalettetotruecolor($image);

                imagesavealpha($image, true);
                imagealphablending($image, false);

                if ( is_array($destination) ) $filename = null;

                // Buffer necessary to get the content generated by gd image, since it is not possible to return the blob directly in a variable.
                ob_start();

                imagepng($image, $filename, $quality);

                $imageBlob = ob_get_contents();

                ob_end_clean();

                // Limpando a memória.
                imagedestroy($image);
                unset($image);
                gc_collect_cycles();

            } 
            else {

                $quality = max(0, min(100, $quality)); // Ensure quality is between 0 and 100

                if (is_array($origin)) {

                    if ( array_key_exists('base64', $origin) )
                        $image = imagecreatefromstring($origin['base64']);
                    else
                        $image = imagecreatefromstring($origin['blob']);

                }
                else {

                    switch ($mime) {

                        case 'png':
                            $image = imagecreatefrompng($origin);
                            break;

                        case 'gif':
                            $image = imagecreatefromgif($origin);
                            break;

                        case 'jpg':
                            $image = imagecreatefromjpeg($origin);
                            break;

                        case 'webp':
                            $image = imagecreatefromwebp($origin);
                            break;

                        case 'avif':
                            $image = imagecreatefromavif($origin);
                            break;

                    }

                }

                imagepalettetotruecolor($image);

                $hasTransparencyTrueColor = function($image) {

                    // Gets the pixel color at position (0, 0)
                    $color = imagecolorat($image, 0, 0);

                    // Extracts the alpha channel
                    $alpha = ($color >> 24) & 0xFF;

                    // Checks if the alpha channel is greater than 0 (transparent)
                    return ($alpha > 0);

                };

                // Getting the predominant color in the image to define the background color.
                // Although gif accepts transparency, it does not work with gd image, so transparency is removed.
                if ( $hasTransparencyTrueColor($image) ) {

                    if ($formatconversion[$format] === 'gif' || !in_array($formatconversion[$format], self::TRANSPARENT_FORMATS)) {
                       
                        $background === '' ?: $background = $cssColorToRgb($background);

                        // Liberando memória.
                        unset($cssColorToRgb);
                        unset($hexToRgb);
                        unset($hslToRgb);
                        unset($hueToRgb);
                        gc_collect_cycles();

                        if ($background === '') {

                            $this->error['background'] = '';

                            $width = imagesx($image);
                            $height = imagesy($image);
                        
                            // Calcula a proporção para redimensionar a imagem
                            $ratio = min(100 / $width, 100 / $height);
                            $newWidth = (int)($width * $ratio);
                            $newHeight = (int)($height * $ratio);
                        
                            // Cria uma nova imagem com as dimensões reduzidas
                            $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
                            imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

                            // Gets the image dimensions
                            $width = imagesx($resizedImage);
                            $height = imagesy($resizedImage);

                            // Array to count the frequency of colors
                            $colorCount = [];

                            // Iterates over each pixel of the image
                            for ($x = 0; $x < $width; $x++) {

                                for ($y = 0; $y < $height; $y++) {

                                    // Gets the pixel color
                                    $rgb = imagecolorat($resizedImage, $x, $y);
                                    $colors = imagecolorsforindex($resizedImage, $rgb);

                                    // Ignores fully transparent pixels
                                    if ($colors['alpha'] === 127) continue;

                                    // Converts the color to a string format for easier counting
                                    $colorString = sprintf("%02x%02x%02x", $colors['red'], $colors['green'], $colors['blue']);

                                    // Increments the count for this color
                                    if ( ! isset( $colorCount[$colorString] ) )
                                        $colorCount[$colorString] = 1;
                                    else
                                        $colorCount[$colorString]++;

                                }

                            }

                            // Sorts the color count array in descending order
                            arsort($colorCount);

                            // If there are no valid colors, returns white as default
                            if ( empty($colorCount) )
                                $predominantColor = "#ffffff"; // White
                            else
                                $predominantColor = key($colorCount); // Returns the most predominant color

                            // Removes the "#" from the beginning of the hexadecimal color
                            $hexColor = ltrim($predominantColor, '#');

                            // Converts the hexadecimal color to RGB
                            $r = hexdec(substr($hexColor, 0, 2));
                            $g = hexdec(substr($hexColor, 2, 2));
                            $b = hexdec(substr($hexColor, 4, 2));

                            // Calculates the brightness using the luminosity formula
                            $brightness = (0.299 * $r + 0.587 * $g + 0.114 * $b);

                            $width = imagesx($image);
                            $height = imagesy($image);

                            // Creates a new image with a white background
                            $newImage = imagecreatetruecolor($width, $height);

                            if ($brightness > $this->brightness) {

                                $color = imagecolorallocatealpha($newImage, 0, 0, 0, 0);
                                imagefill($newImage, 0, 0, $color);

                            } 
                            else {

                                $color = imagecolorallocatealpha($newImage, 255, 255, 255, 0);
                                imagefill($newImage, 0, 0, $color);

                            }

                        }
                        else {

                            // Gets the image dimensions
                            $width = imagesx($image);
                            $height = imagesy($image);

                            // Creates a new image with a white background
                            $newImage = imagecreatetruecolor($width, $height);

                            $color = imagecolorallocatealpha($newImage, $background[0], $background[1], $background[2], 0);
                            
                            imagefill($newImage, 0, 0, $color);

                        }

                        // Copies the image to the new image, preserving transparency
                        imagecopy($newImage, $image, 0, 0, 0, 0, $width, $height);

                        $image = $newImage;

                        imagedestroy($resizedImage);
                        imagedestroy($newImage);
                        unset($resizedImage);
                        unset($newImage);
                        unset($ratio);
                        unset($newWidth);
                        unset($newHeight);
                        unset($width);
                        unset($height);
                        unset($colors);
                        unset($colorString);
                        unset($colorCount);
                        unset($predominantColor);
                        unset($hexColor);
                        unset($r);
                        unset($g);
                        unset($b);
                        unset($brightness);
                        unset($background);
                        gc_collect_cycles();

                    }
                    else {

                        imagealphablending($image, false);
                        imagesavealpha($image, true);

                        $this->error['background'] = '';

                    }

                }
                else {

                    $this->error['background'] = '';

                }

                if ( is_array($destination) ) $filename = null;

                // Buffer necessary to get the content generated by gd image, since it is not possible to return the blob directly in a variable.
                ob_start();

                switch ($formatconversion[$format]) {

                    case 'gif':
                        imagegif($image, $filename);
                        break;

                    case 'jpg':
                        imagejpeg($image, $filename, $quality);
                        break;

                    case 'webp':
                        imagewebp($image, $filename, $quality);
                        break;

                    case 'avif':
                        imageavif($image, $filename, $quality, 0);
                        break;

                }

                $imageBlob = ob_get_contents();

                ob_end_clean();

                imagedestroy($image);
                unset($image);
                gc_collect_cycles();

            }

        }
        else {

            if ( ( ! extension_loaded('imagick') ) && ( !extension_loaded('gd') ) ) {

                $this->error['msg'] = 'Error message: Image manipulation library (Imagick or GD Image) not available!';

                $this->error['etype'] = 'Error type: No image manipulation library available!';

                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);

                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();
                
                throw new RuntimeException("Image manipulation library (Imagick or GD Image) not available!");

            }
            else {

                $this->error['msg'] = 'Error message: The image format or conversion is not supported by any available image manipulation library!';
                
                $this->error['etype'] = 'Error type: Image format or conversion not supported!';
                
                $this->error['eline'] = 'Error line: ' . (__LINE__ - 3);
                
                // Restaura o estado original do Garbage Collection
                if ( ! $gcWasEnabled ) gc_disable();
                
                throw new RuntimeException("The image format or conversion is not supported by any available image manipulation library!");
            
            }

        }

        if ( is_array($destination) ) {

            // Getting the chosen library and used library.
            $this->getLibs['chosenLibrary'] = trim(preg_replace('/^.+?:\s*/m', '', $this->error['libraryc']));
            $this->getLibs['usedLibrary'] = trim(preg_replace('/^.+?:\s*/m', '', $this->error['libraryu']));
            
            // Resetting the error message.
            foreach ($this->error as $index => $key) { $this->error[$index] = ''; }

            if ($destination['data'] === 'blob')
                $destination['data'] = $imageBlob;
            else
                $destination['data'] = base64_encode($imageBlob);

            // Liberando memória.
            unset($imageBlob);
            gc_collect_cycles();

            // Restaura o estado original do Garbage Collection
            if ( ! $gcWasEnabled ) gc_disable();

            return $destination;

        }
        else if ( file_exists($filename) ) { // Checks if the conversion was successful.

            // Deletes the original file.
            if ($delete === true && is_string($origin)) {

                unlink($origin);

                // Checks if the original file was deleted.
                if (file_exists($origin)) {

                    // If it still exists, deletes the converted file and returns an error.
                    unlink($filename);

                    $this->error['destination'] = 'Destination for the file after conversion: ' . $filename;
                    
                    $this->error['msg'] = 'Error message: The original file could not be deleted, please try again!';
                    
                    $this->error['etype'] = 'Error type: Original file not deleted!';
                    
                    $this->error['eline'] = 'Error line: ' . (__LINE__ - 5);

                    // Restaura o estado original do Garbage Collection
                    if ( ! $gcWasEnabled ) gc_disable();

                    throw new RuntimeException("The original file could not be deleted, please try again!");

                }

            }

            // Getting the chosen library and used library.
            $this->getLibs['chosenLibrary'] = trim(preg_replace('/^.+?:\s*/m', '', $this->error['libraryc']));
            $this->getLibs['usedLibrary'] = trim(preg_replace('/^.+?:\s*/m', '', $this->error['libraryu']));

            // Resetting the error message.
            foreach ($this->error as $index => $key) { $this->error[$index] = ''; }

            // Restaura o estado original do Garbage Collection
            if ( ! $gcWasEnabled ) gc_disable();

            return true;

        }
        else {

            $this->error['destination'] = 'Destination for the file after conversion: ' . $filename;

            $this->error['msg'] = 'Error message: An error occurred while converting the file, please try again!';

            $this->error['etype'] = 'Error type: Error converting the file!';

            $this->error['eline'] = 'Error line: ' . (__LINE__ - 4);

            // Restaura o estado original do Garbage Collection
            if ( ! $gcWasEnabled ) gc_disable();

            throw new RuntimeException("An error occurred while converting the file, please try again!");

        }

    }

    /**
     * Prints the error message or return json contain the errors.
     * In case of doubt, follow the link to see documentation:
     * https://github.com/pedrohrigolin/Img-Converter-PHP
     *
     * @author	Pedro Rigolin
     * @since	v0.0.1
     * @version	v1.0.0	Friday, March 14th, 2025.
     * @access	public
     * @param	string	$type	Default: null
     * @return	void
     * @link https://github.com/pedrohrigolin/Img-Converter-PHP
     */
    public function display_errors(null|string $type = null) {
        
        if ($type !== null && strtolower($type) !== 'json') {
            throw new InvalidArgumentException("The parameter \$type must be of type null or be of type string and have the value json.");
        }

        $regex = '/^.+?:\s*/m';

        $msg = preg_filter($regex, '', $this->error);

        $regex = '/^.+?:\s*\K.+?$/m';

        $title = preg_filter($regex, '', $this->error);

        if ($type === null && !empty($msg)) { /* Prints the formatted error */
            $html = '<div style="border: 1px solid #990000; padding-left: 20px; margin: 0 0 10px 0;"><h2 style="display: block; font-weight: bold; unicode-bidi: isolate;">Imgconverter error handling</h2>';

            foreach ($msg as $key => $value) {
                $html = $html . '<div style="display: block;"><p style="display: inline-block; font-weight: bold; unicode-bidi: isolate;" >' . htmlspecialchars($title[$key]) . '</p><p style="display: inline-block; margin-left: 5px; unicode-bidi: isolate;">' . htmlspecialchars($value) . '</p></div>';
            }

            $html = $html . '</div>';

            echo $html;
        } else { /* Returns a JSON */
            $json = [];

            foreach ($msg as $key => $value) {
                $json[trim($title[$key])] = $value;
            }

            return json_encode($json);
        }
    }

    /**
     * Return a array contain the chosen library and used library on convert image.
     *
     * @author	Pedro Rigolin
     * @since	v0.0.1
     * @version	v1.0.0	Friday, March 14th, 2025.
     * @access	public
     * @return	array
     */
    public function getLibraries() : array{
        return $this->getLibs;
    }

    /**
     * Returns the available formats and libraries.
     *
     * @author	Pedro Rigolin
     * @since	v0.0.1
     * @version	v1.0.0	Friday, March 14th, 2025.
     * @access	public
     * @return	array
     */
    public function availableFormats() : array{

        // Getting the formats supported by the gd extension.
        if (extension_loaded('gd')) {
            $gdformats = [
                'read' => [
                    0 => function_exists('imagecreatefrompng') ? 'png' : '',
                    1 => function_exists('imagecreatefromjpeg') ? 'jpg' : '',
                    2 => function_exists('imagecreatefromwebp') ? 'webp' : '',
                    3 => function_exists('imagecreatefromavif') ? 'avif' : '',
                    4 => function_exists('imagecreatefromgif') ? 'gif' : '',
                ],

                'create' => [
                    0 => function_exists('imagepng') ? 'png' : '',
                    1 => function_exists('imagejpeg') ? 'jpg' : '',
                    2 => function_exists('imagewebp') ? 'webp' : '',
                    3 => function_exists('imageavif') ? 'avif' : '',
                    4 => function_exists('imagegif') ? 'gif' : '',
                ],
            ];
        }

        // Getting the formats supported by Imagick, if the extension is available.
        if (extension_loaded('imagick')) {
            $imformats = new Imagick();
            $imagickformats = $imformats->queryFormats();
            $imformats->clear();
            $imformats->destroy();

            foreach($imagickformats as $index => $value){
                $imagickformats[$index] = strtolower($value);
            }
            
            $imagickformats = array_intersect($imagickformats, self::FORMATS);

        }

        $formats = [];

        if(isset($gdformats)){
            $formats['gd']['read'] = preg_grep('/^\s*$/m', $gdformats['read'], PREG_GREP_INVERT);
            $formats['gd']['write'] = preg_grep('/^\s*$/m', $gdformats['create'], PREG_GREP_INVERT);
        }

        if(isset($imagickformats)){
            $formats['imagick'] = $imagickformats;
        }

        return $formats;

    }

    public function getFilename() : array {
        return $this->filename;
    }
}