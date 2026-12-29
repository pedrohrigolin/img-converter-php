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
        'enlarge' => false,
        'size' => null,
        'orientation' => null,
        'dpi' => 72,
        'pages' => 1,
        'output' => 'stack'

    ];

    // Frames of animated GIF and WebP. Null means the default of the output format
    private $animation = [

        'frames' => null,
        'output' => null,
        'delay' => 100,
        'loop' => null

    ];

    // TODO: Arrumar a ordem dos parâmteros.

    // Variable to store the chosen library and used library for image conversion.
    private $getLibs = [
        'chosenLibrary' => '',
        'usedLibrary' => ''
    ];

    private $library;

    private $strict = false;

    private $allowSvg = false;
    private $allowPostScript = false;

    private $brightness = 127.5;

    private $filename = [

        'filename' => null,
        'path' => null

    ];

    private const FORMATS = [
        '3fr' => '3fr',
        'aai' => 'aai',
        'ai' => 'ai',
        'apng' => 'apng',
        'art' => 'art',
        'arw' => 'arw',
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
        'cin' => 'cin',
        'cip' => 'cip',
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
        'fits' => 'fits',
        'fts' => 'fts',
        'g3' => 'g3',
        'g4' => 'g4',
        'gif' => 'gif',
        'gif87' => 'gif',
        'gray' => 'gray',
        'graya' => 'graya',
        'group4' => 'group4',
        'h' => 'h',
        'hdr' => 'hdr',
        'heic' => 'heic',
        'heif' => 'heif',
        'hrz' => 'hrz',
        'icb' => 'icb',
        'ico' => 'ico',
        'icon' => 'ico',
        'iiq' => 'iiq',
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
        'k25' => 'k25',
        'kdc' => 'kdc',
        'mac' => 'mac',
        'map' => 'map',
        'mat' => 'mat',
        'mef' => 'mef',
        'miff' => 'miff',
        'mng' => 'mng',
        'mono' => 'mono',
        'mpc' => 'mpc',
        'mrw' => 'mrw',
        'mtv' => 'mtv',
        'nef' => 'nef',
        'nrw' => 'nrw',
        'orf' => 'orf',
        'otb' => 'otb',
        'pal' => 'pal',
        'palm' => 'palm',
        'pam' => 'pam',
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
        'pfm' => 'pfm',
        'pgm' => 'pgm',
        'pgx' => 'pgx',
        'picon' => 'picon',
        'pict' => 'pict',
        'pix' => 'pix',
        'pjpeg' => 'jpg',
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
        'ps' => 'ps',
        'ps2' => 'ps',
        'ps3' => 'ps',
        'psb' => 'psb',
        'psd' => 'psd',
        'ptif' => 'ptif',
        'pwp' => 'pwp',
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
        'six' => 'six',
        'sixel' => 'sixel',
        'sr2' => 'sr2',
        'srf' => 'srf',
        'sun' => 'sun',
        'tga' => 'tga',
        'tiff' => 'tiff',
        'tiff64' => 'tiff',
        'tim' => 'tim',
        'ubrl' => 'ubrl',
        'ubrl6' => 'ubrl6',
        'uil' => 'uil',
        'uyvy' => 'uyvy',
        'vda' => 'vda',
        'vicar' => 'vicar',
        'viff' => 'viff',
        'vips' => 'vips',
        'vst' => 'vst',
        'wbmp' => 'wbmp',
        'webp' => 'webp',
        'wpg' => 'wpg',
        'x3f' => 'x3f',
        'xbm' => 'xbm',
        'xcf' => 'xcf',
        'xpm' => 'xpm',
        'xps' => 'xps',
        'xv' => 'xv',
        'xwd' => 'xwd',
        'ycbcr' => 'ycbcr',
        'ycbcra' => 'ycbcra',
        'yuv' => 'yuv',
        'exr' => 'exr',
        'svg' => 'svg',
        'rwz' => 'rwz',
        'fff' => 'fff',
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
        'application/pdf',
    
        // BMP
        'image/bmp', 'image/x-bmp', 'image/x-ms-bmp', 'image/x-bitmap', 'image/x-xbitmap', 'image/x-win-bitmap', 'image/x-windows-bmp', 'image/ms-bmp', 'application/bmp', 'application/x-bmp', 'application/x-win-bitmap',
    
        // SVG
        'image/svg+xml',
    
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
        'image/x-xbitmap',
    
        // JPEG 2000 and variations
        'image/jp2', 'image/jpx', 'image/jpm', 'video/mj2',
    
        // JPEG XL
        'image/jxl',
    
        // JPEG XR
        'image/vnd.ms-photo',
    
        // APNG
        'image/apng',
    
        // PostScript
        'application/postscript', 'application/eps', 'application/x-eps', 'image/eps', 'image/x-eps',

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

    private const REGEX_SPACE_UNI = '/^[\s\p{Z}\p{Cc}\p{Cf}]+|[\s\p{Z}\p{Cc}\p{Cf}]+$/u';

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

        if ($config !== null) {
            $this->initialize($config);
        }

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

        if ( isset( $config['animation'] ) ) {
            $this->animation = $this->mergeAnimationOptions($this->animation, $config['animation']);
        }        

        if ( isset( $config['pdf'] ) ) {
            $this->pdf = $this->mergePdfOptions($this->pdf, $config['pdf']);
        }        

        if ( isset( $config['strict'] ) ) {

            if ( $config['strict'] === false || $config['strict'] === true ) {

                $this->strict = $config['strict'];

            } 
            else {

                $this->fail('The strict value must be true or false!', 'Incorrect strict value.', __LINE__);

            }

        }

        if ( isset ($config['brightness'] ) ) {

            if ( is_numeric( $config['brightness'] ) ) {

                $this->brightness = floatval($config['brightness']);

            } 
            else {

                $this->fail('The brightness value must be numeric!', 'Incorrect brightness value.', __LINE__);

            }
        }

        if ( isset( $config['allowsvg'] ) ) {
            $this->allowSvg = $config['allowsvg'] === true;
        }

        if ( isset( $config['allowpostscript'] ) ) {
            $this->allowPostScript = $config['allowpostscript'] === true;
        }

        if ( array_key_exists('library', $config) ) {

            if ( $config['library'] === null ) {

                $this->library = null;

            } 
            else if ( strtolower($config['library']) !== 'gd' && strtolower($config['library']) !== 'imagick' ) {

                $this->fail('Incorrect library name!', 'Incorrect name.', __LINE__);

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
        ?int $quality = null, 
        ?bool $delete = null, 
        ?string $background = null,
        ?array $pdf = null,
        ?array $animation = null
    
    ): bool|array {

        // A list of files becomes a single PDF, GIF or WebP
        if (is_array($origin) && is_int(array_key_first($origin))) {
            return $this->convertList($origin, $format, $filename, $destination, $quality, $delete, $background, $pdf, $animation);
        }

        $this->brightness = max( 0, min( 255, $this->brightness ) );
        
        $format ??= $this->params['format'];

        if ($format === null || $format === '') {
            throw new InvalidArgumentException("The second parameter \$format is mandatory.");
        }
        
        // Weak typing turns true into "1" and false into ""
        if ($destination === '1' || $destination === '') {

            throw new InvalidArgumentException("The parameter \$destination must be of type string, array or null.");

        }

        // Priority: argument, then configuration, then default value
        $filename    ??= $this->params['filename'] ?: null;
        $destination ??= $this->params['destination'] ?: null;
        $quality     ??= (int) ($this->params['quality'] ?? 100);
        $delete      ??= (bool) $this->params['delete'];
        $background  ??= $this->params['background'] ?: '';

        // The file name cannot contain directories
        if ($filename !== null && strpbrk($filename, '/\\') !== false) {

            throw new InvalidArgumentException("The parameter \$filename cannot contain slashes.");

        }
        
        // Resetting the error message.
        foreach ($this->error as $index => $key) { $this->error[$index] = ''; }

        $this->filename = null;

        // Library detection
        $library = $this->resolveLibrary();

        // PDF options of this call: argument, then configuration, then default
        $pdfOptions = $this->mergePdfOptions($this->pdf, $pdf ?? []);

        $format = strtolower($format);

        $formatconversion = self::FORMATS;

        $mimetypes = $this->getAcceptedMimeTypes();
        
        // Getting the formats supported by the gd extension.
        if ( extension_loaded('gd') ) {
            $gdformats = $this->getGdFormats();
        }

        // Getting the formats supported by Imagick, if the extension is available.
        if ( extension_loaded('imagick') ) {
            $imagickformats = Imagick::queryFormats();
        }

        // Adding a message in case of an error.
        $this->error['quality'] = 'Conversion quality: ' . $quality;

        $this->error['delete'] = ($delete === false) ? 'Delete original file: FALSE' : 'Delete original file: TRUE';

        $this->error['background'] = ($background === '') ? '' : 'Background color: ' . trim($background);

        // Adding the conversion format in case of an error.
        $this->error['format'] = 'Conversion format: ' . $format;

        if ( ! function_exists('mime_content_type') ) {

            throw new RuntimeException("mime_content_type function is not available.");

        }
        
        if ( is_array($origin) ) {

            $origin = array_change_key_case($origin, CASE_LOWER);

            if ( array_key_exists('blob', $origin) || array_key_exists('base64', $origin) ) {

                if ( array_key_exists('base64', $origin) ) {

                    $this->error['origin'] = 'Original file: Base64';

                    $origin['base64'] = base64_decode($origin['base64']);

                    if ($origin['base64'] === false) {

                        throw new InvalidArgumentException("Invalid base64 string.");

                    }

                    $data = $origin['base64'];

                }
                else {

                    $this->error['origin'] = 'Original file: Blob';

                    $data = $origin['blob'];

                }

                $mimeType = $this->getDataMimeType($data);

                // Checking if the file format is accepted.
                if ( ! in_array( $mimeType, $mimetypes ) ) {

                    $this->fail('The original file format is not accepted!', 'File format not accepted!', __LINE__);

                }

                // Adding the original file format in case of an error.
                $this->error['mime_type'] = 'Original file format: ' . $mimeType;

                //Used by Gd Image.
                $mime = $this->gdFormat($mimeType);

                unset($data);

            } 
            else {

                $this->fail('The array provided in the first parameter does not contain the blob or base64 key!', 'Invalid array!', __LINE__);
            
            }
            
        }
        else {

            $origin = $this->realpath($origin);

            $this->error['origin'] = 'Original file: ' . $origin;

            // Checking if the file exists.
            if ( ! file_exists($origin) && is_string($origin) ) {

                $this->fail('The specified file does not exist!', 'File not found!', __LINE__);

            }

            // Adding the original file format in case of an error.
            $mimeType = mime_content_type($origin);

            $this->error['mime_type'] = 'Original file format: ' . $mimeType;

            // Checking if the file format is accepted.
            if ( ! in_array( $mimeType, $mimetypes ) ) {

                $this->fail('The original file format is not accepted!', 'File format not accepted!', __LINE__);

            }

            $mime = $this->gdFormat($mimeType);

        }

        // Liberando memória.
        unset($mimetypes);
        
        // Checking if the conversion format is accepted.
        if ( ! in_array( $format, array_keys($formatconversion) ) ) {

            $this->fail('The specified conversion format is not accepted!', 'Conversion format not accepted!', __LINE__);

        }

        [$destination, $filename] = $this->resolveOutput($origin, $destination, $filename, $formatconversion[$format]);        

        // Check if the chosen library can convert the file. If cannot, check if can be used another library.
        if ($this->error['libraryc'] !== '') {
            $library = $this->ensureLibraryCanConvert($library, $mime ?? null, $formatconversion[$format], $gdformats ?? [], $imagickformats ?? []);
        }

        // Animated GIF and WebP
        $animationOptions = $this->mergeAnimationOptions($this->animation, $animation ?? []);
        $source = $this->readFrames($origin);

        if ($source !== null && ($source->getNumberImages() > 1 || $animation !== null)) {

            $animated = in_array($formatconversion[$format], ['gif', 'webp']);

            if ($this->library !== 'gd' || ! $this->strict) {

                $this->error['libraryu'] = 'Used library: Imagick';
                return $this->convertFrames($source, $origin, $formatconversion[$format], $quality, $background, $destination, $filename, $delete, $pdfOptions, $animationOptions);

            }

            if ($animated || $animation !== null) {
                $this->fail('Animations require the Imagick library!', 'Cannot convert image!', __LINE__);
            }

        }
        else if ($animation !== null) {
            $this->fail('This file does not accept animation options!', 'Invalid animation option.', __LINE__);
        }

        // PDF to PDF, or PDF pages saved separately
        if (($pdfOptions['output'] !== 'stack' || $formatconversion[$format] === 'pdf') && $library === 'imagick' && $this->isPdf($origin)) {
            return $this->convertPdfPagesSeparately($origin, $formatconversion[$format], $quality, $background, $destination, $filename, $delete, $pdfOptions);
        }

        // Executes the conversion to the desired format.
        if ( $library === 'imagick' && in_array( strtoupper($formatconversion[$format]), $imagickformats ) ) {
            
            $imageBlob = $this->convertWithImagick($origin, $formatconversion[$format], $quality, $background, $destination, $filename, $pdfOptions);

        }
        else if (extension_loaded('gd') && in_array($mime, $gdformats['read']) && in_array($formatconversion[$format], $gdformats['create'])) {
            
            $imageBlob = $this->convertWithGd($origin, $mime, $formatconversion[$format], $quality, $background, $destination, $filename);

        }
        else {

            if ( ( ! extension_loaded('imagick') ) && ( !extension_loaded('gd') ) ) {

                $this->fail('Image manipulation library (Imagick or GD Image) not available!', 'No image manipulation library available!', __LINE__);

            }
            else {

                $this->fail('The image format or conversion is not supported by any available image manipulation library!', 'Image format or conversion not supported!', __LINE__);
            
            }

        }

        if ( is_array($destination) ) {

            $this->storeLibrariesAndResetErrors();

            if ($destination['data'] === 'blob')
                $destination['data'] = $imageBlob;
            else
                $destination['data'] = base64_encode($imageBlob);

            // Liberando memória.
            unset($imageBlob);

            return $destination;

        }
        else if ( file_exists($filename) ) { // Checks if the conversion was successful.

            // Deletes the original file.
            if ($delete === true && is_string($origin) && realpath($origin) !== realpath($filename)) {

                unlink($origin);

                // Checks if the original file was deleted.
                if (file_exists($origin)) {

                    // If it still exists, deletes the converted file and returns an error.
                    unlink($filename);

                    $this->error['destination'] = 'Destination for the file after conversion: ' . $filename;
                    
                    $this->fail('The original file could not be deleted, please try again!', 'Original file not deleted!', __LINE__);

                }

            }

            $this->storeLibrariesAndResetErrors();

            return true;

        }
        else {

            $this->error['destination'] = 'Destination for the file after conversion: ' . $filename;

            $this->fail('An error occurred while converting the file, please try again!', 'Error converting the file!', __LINE__);

        }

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
            $gdformats = $this->getGdFormats();
        }

        // Getting the formats supported by Imagick, if the extension is available.
        if (extension_loaded('imagick')) {
            $imagickformats = array_intersect(array_map('strtolower', Imagick::queryFormats()), self::FORMATS);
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

    public function getFilename() : ?array {
        return $this->filename;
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

        // Nothing to print without an error
        if ($type === null && empty($msg)) return null;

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

    // Returns the configured library or detects one
    private function resolveLibrary(): string {

        $library = $this->library;

        if ( $library === null ) {

            if ( extension_loaded('imagick') ) {

                $library = 'imagick';

            }
            else if ( extension_loaded('gd') ) {

                $library = 'gd';

            }
            else {

                $this->fail('Image manipulation library (Imagick or GD Image) not available!', 'No image manipulation library available!', __LINE__);

            }

        }
        else {

            if ( $library === 'gd' && !extension_loaded('gd') ) {

                $this->fail('GD Image library not available! Try to use Imagick library.', 'Image manipulation library (GD Image) not available!', __LINE__);

            }
            else if ( $library === 'imagick' && !extension_loaded('imagick') ) {

                $this->fail('Imagick library not available! Try to use GD Image library.', 'Image manipulation library (Imagick) not available!', __LINE__);

            }
            else if ( $library !== 'gd' && $library !== 'imagick' ) {

                $this->fail('Incorrect library name!', 'Incorrect name.', __LINE__);

            }

            $this->error['libraryc'] = 'Chosen library: ' . ucfirst($library);

        }

        $this->error['libraryu'] = 'Used library: ' . ucfirst($library);

        return $library;

    }

    // Returns the chosen library if it can convert, or the other one when strict mode is off
    private function ensureLibraryCanConvert(string $library, ?string $mime, string $format, array $gdformats, array $imagickformats): string {

        $can = [

            'gd' => extension_loaded('gd') && in_array($mime, $gdformats['read']) && in_array($format, $gdformats['create']),

            'imagick' => extension_loaded('imagick') && in_array(strtoupper($format), $imagickformats),

        ];

        if ($can[$library]) return $library;

        $other = $library === 'gd' ? 'imagick' : 'gd';

        if ( ! $can[$other] ) {

            $this->fail('Image manipulation library (Imagick or GD Image) not available!', 'No image manipulation library available!', __LINE__);

        }

        if ($this->strict !== false) {

            $name = ucfirst($library);
            $otherName = ucfirst($other);

            $this->fail("The $name library cannot convert the image, try to use $otherName!", 'Cannot convert image!', __LINE__);

        }

        $this->error['libraryu'] = 'Used library: ' . ucfirst($other);

        return $other;

    }

    // Formats that the installed GD extension can read and create
    private function getGdFormats(): array {

        return [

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

    private function gdFormat(string $mimeType): ?string {

        return match ($mimeType) {
            'image/jpeg', 'image/pjpeg' => 'jpg',
            'image/png', 'image/x-png', 'image/apng' => 'png',
            'image/webp' => 'webp',
            'image/avif' => 'avif',
            'image/gif' => 'gif',
            default => null,
        };

    }

    // Detects the MIME type of blob data through a temporary file
    private function getDataMimeType(string $data): string {

        $tempfile = tmpfile();

        try {

            fwrite($tempfile, $data);

            return mime_content_type($tempfile);

        }
        finally {

            fclose($tempfile);

        }

    }

    // Defines where the converted file goes. Returns [destination, filename]
    private function resolveOutput(string|array $origin, string|array|null $destination, ?string $filename, string $extension): array {

        // Checking if the destination directory was specified. If not, gets the directory of the original file.
        if ($destination === null && is_string($origin)) {

            $destination = dirname($origin, 1);
        
        }
        
        if ( is_string($destination) ) {

            $destination = $this->realpath($destination);

            // Checking if the destination directory includes the file name.
            if (str_ends_with(strtolower($destination), '.' . $extension)) {

                $filename = pathinfo($destination, PATHINFO_BASENAME);
                $destination = pathinfo($destination, PATHINFO_DIRNAME);

            }

            // If the destination directory does not exist, creates a new directory with the specified destination directory name.
            if ( ! file_exists($destination) ) {

                mkdir($destination, 0755, true);

            }

            // If the specified destination directory does not have a / at the end, adds / at the end.
            $length = strlen($destination);

            strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? $last = strrpos($destination, '\\') : $last = strrpos($destination, '/');

            if ( $last !== ($length - 1) ) {

                strtoupper(substr(PHP_OS, 0, 3)) === 'WIN' ? $destination = $destination . '\\' : $destination = $destination . '/';
            
            }

            if ( $filename === null && is_string($origin) ) {

                $filename = pathinfo($origin, PATHINFO_FILENAME);

            }
            else if ($filename === null && is_array($origin)) {

                $this->fail('The file name was not specified!', 'File name not specified!', __LINE__);

            }
            else {

                // Getting only the file name, without the extension.
                $filename = $this->removeFormatExtension($filename);

            }

            // GETTING THE FILE NAME TO DISPLAY IN CASE OF AN ERROR.
            $this->error['filename'] = 'Chosen name for the converted file: ' . $filename . '.' . $extension;

            $this->filename['filename'] = $filename.'.' . $extension;
            $this->filename['path'] = $destination;

            $filename = $destination . $filename . '.' . $extension;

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
                $filename = $this->removeFormatExtension($filename);

                $filename = $filename.'.'.$extension;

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
                $filename = $this->removeFormatExtension($filename);

                $filename = $filename.'.'.$extension;

                $destination['filename'] = $filename;

            }

        }    

        return [$destination, $filename];

    }

    // Removes the extension only when it is a known format, so "photo.v2" is kept
    private function removeFormatExtension(string $filename): string {

        $extension = pathinfo($filename, PATHINFO_EXTENSION);

        if ( ! array_key_exists(strtolower($extension), self::FORMATS) ) return $filename;

        return substr($filename, 0, -(strlen($extension) + 1));

    }    

    private function realpath( string $path ): string {

        $path = preg_replace( self::REGEX_SPACE_UNI, '', $path ) ?? $path;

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

    // Converts using Imagick. Returns the content when the destination is an array
    private function convertWithImagick(string|array $origin, string $format, int $quality, string $background, string|array|null $destination, ?string $filename, array $pdfOptions, ?Imagick $document = null): ?string {
        
        $quality = max( 1, min(100, $quality) ); // Ensure quality is between 1 and 100

        $image = new Imagick();

        // Resolution used to render vector input, such as PDF
        if ($pdfOptions['dpi'] !== 72) {
            $image->setResolution($pdfOptions['dpi'], $pdfOptions['dpi']);
        }        

        try {

            if ($format !== 'pdf' && $this->isPdf($origin)) {

                $image = $this->readPdfPages($origin, $format, $background, $pdfOptions);

            }
            else if ( is_array($origin) ) {
            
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

            if ( ! in_array($format, self::TRANSPARENT_FORMATS) ) {
                
                if ( $image->getImageAlphaChannel() || $format === 'pdf' ) {

                    $background === '' ?: $background = $this->cssColorToRgb($background);

                    $background === '' ?: $background = 'rgb(' . implode(',', $background) . ')';

                    if ( $background !== '' && class_exists('ImagickPixel') ) {

                        $imPixel = new ImagickPixel();
                    
                    }

                    if ( isset($imPixel) && $imPixel->setColor($background) ) {

                        $background = $imPixel;
                    
                    }

                    // A page with a defined size gets white margins unless a background is given
                    if ($background === '' && $format === 'pdf' && ($pdfOptions['size'] !== null || ($pdfOptions['width'] > 0 && $pdfOptions['height'] > 0))) {
                        $background = new ImagickPixel('white');
                    }                    
                    
                    if ($background === '') {

                        $rgb = implode(',', $this->getAutoBackgroundImagick($image));

                        $background = new ImagickPixel("rgb($rgb)");

                    }

                    $newImage = $this->composeImagick($image, $format, $background, $pdfOptions);

                    // Replaces the original image with the new image
                    $image = $newImage;

                    // Liberando memória.
                    if(isset($imPixel)){

                        $imPixel->clear();
                    
                        $imPixel->destroy();
                        
                        unset($imPixel);
                    
                    }

                    unset($background);
                    
                }
                else
                    $this->error['background'] = '';
                
            }
            else
                $this->error['background'] = '';

            // When building a list, the page is added to the document instead of being saved
            if ($document !== null) {

                $image->setImageFormat('pdf');
                $image->setImageCompressionQuality($quality);
                $document->addImage($image);
                $imageBlob = null;

            }
            else {

                $imageBlob = $this->encodeImageImagick($image, $format, $quality, is_array($destination) ? null : $filename);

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
            
        }

        return $imageBlob;

    }

    // Merges and validates PDF options. Returns the resulting array
    private function mergePdfOptions(array $current, array $options): array {

        $options = array_change_key_case($options, CASE_LOWER);

        // A new size replaces the width and height previously defined
        if ( isset($options['size']) && ! isset($options['width']) && ! isset($options['height']) ) {
            $current['width'] = 0;
            $current['height'] = 0;
        }

        foreach ($options as $key => $value) {

            $valid = match ($key) {
                'size' => $value === null || (is_string($value) && isset(self::PAGE_SIZES[strtolower($value)])),
                'width', 'height' => is_int($value) && $value >= 0,
                'orientation' => in_array($value, [null, 'portrait', 'landscape', 'auto'], true),
                'resize', 'bestfit', 'enlarge' => is_bool($value),
                'dpi' => is_int($value) && $value > 0,
                'pages' => $value === 'all' || $this->arePageNumbers((array) $value),
                'output' => in_array($value, ['stack', 'zip', 'files'], true),
                default => false,
            };

            if ( ! $valid ) {
                $this->fail("Invalid PDF option: $key", 'Invalid PDF option.', __LINE__);
            }

            $current[$key] = $value;

        }

        return $current;

    }

    // Page size in pixels, from points and dpi. Returns [0, 0] when no page is defined
    private function getPdfPageSize(array $pdfOptions, int $imageWidth, int $imageHeight): array {

        $size = $pdfOptions['size'] === null ? ['width' => 0, 'height' => 0] : self::PAGE_SIZES[strtolower($pdfOptions['size'])];

        // Manual measures have priority over the size name
        $width = $pdfOptions['width'] ?: $size['width'];
        $height = $pdfOptions['height'] ?: $size['height'];

        $orientation = $pdfOptions['orientation'];

        if ($orientation === 'auto') {
            $orientation = $imageWidth > $imageHeight ? 'landscape' : 'portrait';
        }

        if ($orientation === 'landscape') {
            [$width, $height] = [max($width, $height), min($width, $height)];
        }
        else if ($orientation === 'portrait') {
            [$width, $height] = [min($width, $height), max($width, $height)];
        }

        return [
            (int) round($width * $pdfOptions['dpi'] / 72),
            (int) round($height * $pdfOptions['dpi'] / 72),
        ];

    }

    // True when every item is a positive integer or numeric string
    private function arePageNumbers(array $pages): bool {

        foreach ($pages as $page) {
            if ( ! (is_int($page) || is_string($page)) || ! preg_match('/^[1-9]\d*$/', (string) $page) ) return false;
        }

        return $pages !== [];

    }

    private function isPdf(string|array $origin): bool {

        $mimeType = is_array($origin) ? $this->getDataMimeType($origin['base64'] ?? $origin['blob']) : mime_content_type($origin);

        return $mimeType === 'application/pdf';

    }

    // Renders the selected pages of a PDF. Returns [page number => image]
    private function renderPdfPages(string|array $origin, string $background, array $pdfOptions): array {

        // A temporary copy handles blob input and avoids special characters in the path
        $tempfile = tmpfile();
        fwrite($tempfile, is_array($origin) ? ($origin['base64'] ?? $origin['blob']) : file_get_contents($origin));
        $source = 'pdf:' . stream_get_meta_data($tempfile)['uri'];

        // 'all' reads the whole document at once, a list reads one page at a time
        $numbers = $pdfOptions['pages'] === 'all' ? [null] : array_unique(array_map('intval', (array) $pdfOptions['pages']));

        // Pages are white unless a background is given
        $color = $background === '' ? 'white' : 'rgb(' . implode(',', $this->cssColorToRgb($background)) . ')';

        $pages = [];

        try {

            foreach ($numbers as $number) {

                $document = new Imagick();
                $document->setResolution($pdfOptions['dpi'], $pdfOptions['dpi']);

                try {
                    $document->readImage($number === null ? $source : $source . '[' . ($number - 1) . ']');
                }
                catch (ImagickException $e) {

                    $label = $number === null ? 'the pages' : "page $number";
                    $this->fail("Could not read $label of the PDF!", 'Page not found.', __LINE__);

                }

                foreach ($document as $index => $frame) {

                    $page = $frame->getImage();
                    $page->setImageBackgroundColor($color);
                    $page->setImageAlphaChannel(Imagick::ALPHACHANNEL_REMOVE);

                    $pages[$number ?? $index + 1] = $page;

                }

                $document->clear();

            }

        }
        finally {
            fclose($tempfile);
        }

        return $pages;

    }

    // Returns the selected page of a PDF, or all of them stacked vertically
    private function readPdfPages(string|array $origin, string $format, string $background, array $pdfOptions): Imagick {

        $pages = $this->renderPdfPages($origin, $background, $pdfOptions);

        if (count($pages) === 1) return reset($pages);

        $width = max(array_map(fn($page) => $page->getImageWidth(), $pages));
        $height = array_sum(array_map(fn($page) => $page->getImageHeight(), $pages));

        $limit = ['jpg' => 65500, 'webp' => 16383, 'gif' => 65535, 'avif' => 65535][$format] ?? null;

        if ($limit !== null && max($width, $height) > $limit) {
            $this->fail("The stacked image exceeds the $format size limit, use png or fewer pages!", 'Image too large for the format.', __LINE__);
        }

        $stack = new Imagick();
        $stack->newImage($width, $height, reset($pages)->getImageBackgroundColor());
        $stack->setImageFormat('png');

        $y = 0;

        foreach ($pages as $page) {

            $stack->compositeImage($page, Imagick::COMPOSITE_OVER, intdiv($width - $page->getImageWidth(), 2), $y);
            $y += $page->getImageHeight();
            $page->clear();

        }

        return $stack;

    }

    // Converts PDF pages into separate images, inside a zip or loose in the destination
    private function convertPdfPagesSeparately(string|array $origin, string $format, int $quality, string $background, string|array|null $destination, ?string $filename, bool $delete, array $pdfOptions): bool|array {

        $quality = max(1, min(100, $quality));

        $pages = $this->renderPdfPages($origin, $background, $pdfOptions);

        $contents = [];

        // Stacked PDF output is a single document with one page per selected page
        $document = $format === 'pdf' && $pdfOptions['output'] === 'stack' ? new Imagick() : null;

        foreach ($pages as $number => $page) {

            if ($format === 'pdf') {

                // Rendered pages go through the same composition as any other image
                $page->setImageFormat('png');
                $result = $this->convertWithImagick(['blob' => $page->getImageBlob()], 'pdf', $quality, $background, ['data' => 'blob'], null, $pdfOptions, $document);

            }
            else {
                $result = $this->encodeImageImagick($page, $format, $quality, null);
            }

            if ($document === null) $contents[$number] = $result;

            $page->clear();

        }

        if ($document !== null) {

            $contents = [1 => $document->getImagesBlob()];
            $document->clear();

        }

        return $this->deliverOutputs($contents, $format, $pdfOptions['output'], $origin, $destination, $filename, $delete);

    }

    // Saves or returns the generated files. $contents is [page or frame number => content]
    private function deliverOutputs(array $contents, string $extension, string $mode, string|array $origin, string|array|null $destination, ?string $filename, bool $delete): bool|array {

        $toArray = is_array($destination);
        // With an array destination and no name, uses the origin name, or "page" for blob/base64
        $target = $toArray ? ($destination['filename'] ?? (is_string($origin) ? $origin : 'page')) : $filename;
        $name = pathinfo($target, PATHINFO_FILENAME);
        $directory = $toArray ? '' : dirname($target) . DIRECTORY_SEPARATOR;

        // A single file has no number in its name
        $files = [];

        foreach ($contents as $number => $data) {
            $files[count($contents) === 1 ? "$name.$extension" : "$name-$number.$extension"] = $data;
        }

        $outputs = [];
        $entry = null;
        $content = null;

        if (count($files) === 1) {

            $entry = array_key_first($files);
            $content = $files[$entry];

        }
        else if ($mode === 'zip') {

            $entry = "$name.zip";
            $content = $this->createZip($files);

        }
        else if ($toArray) {

            $this->fail("The 'files' output saves to disk, use 'zip' to receive the content!", 'Invalid output.', __LINE__);

        }

        if ($toArray) {

            $destination['filename'] = $entry;
            $destination['data'] = $destination['data'] === 'blob' ? $content : base64_encode($content);

        }
        else {

            foreach ($entry === null ? $files : [$entry => $content] as $file => $data) {

                try {
                    $this->saveFile($directory . $file, $data);
                }
                catch (RuntimeException $e) {

                    foreach ($outputs as $created) unlink($created);

                    throw $e;

                }

                $outputs[] = $directory . $file;

            }

            $this->filename = ['filename' => $entry ?? array_keys($files), 'path' => $directory];

        }

        if ($delete && ! $toArray && is_string($origin) && ! in_array(realpath($origin), array_map('realpath', $outputs), true)) {

            if ( ! unlink($origin) ) {
                $this->fail('The original file could not be deleted, please try again!', 'Original file not deleted!', __LINE__);
            }

        }

        $this->storeLibrariesAndResetErrors();

        return $toArray ? $destination : true;

    }

    // Merges and validates animation options. Returns the resulting array
    private function mergeAnimationOptions(array $current, array $options): array {

        foreach (array_change_key_case($options, CASE_LOWER) as $key => $value) {

            $valid = match ($key) {
                'frames' => $value === null || $value === 'all' || $this->arePageNumbers((array) $value),
                'output' => in_array($value, [null, 'animate', 'stack', 'zip', 'files'], true),
                'delay' => is_int($value) && $value > 0,
                'loop' => $value === null || (is_int($value) && $value >= 0),
                default => false,
            };

            if ( ! $valid ) {
                $this->fail("Invalid animation option: $key", 'Invalid animation option.', __LINE__);
            }

            $current[$key] = $value;

        }

        return $current;

    }

    // Returns the full frames of a GIF or WebP, or null for other formats
    private function readFrames(string|array $origin): ?Imagick {

        if ( ! extension_loaded('imagick') ) return null;

        $data = is_array($origin) ? ($origin['base64'] ?? $origin['blob']) : null;
        $mimeType = $data === null ? mime_content_type($origin) : $this->getDataMimeType($data);

        if ( ! in_array($mimeType, ['image/gif', 'image/webp']) ) return null;

        $image = new Imagick();
        $data === null ? $image->readImage($origin) : $image->readImageBlob($data);

        $frames = $image->coalesceImages();
        $image->clear();

        return $frames;

    }

    // Returns [frame number => image] in the requested order
    private function selectFrames(Imagick $source, int|string|array $frames): array {

        $total = $source->getNumberImages();
        $numbers = $frames === 'all' ? range(1, $total) : array_unique(array_map('intval', (array) $frames));
        $selected = [];

        foreach ($numbers as $number) {

            if ($number > $total) {
                $this->fail("Could not read frame $number of the image!", 'Frame not found.', __LINE__);
            }

            $source->setIteratorIndex($number - 1);
            $selected[$number] = $source->getImage();

        }

        return $selected;

    }

    // Converts the frames of a GIF or WebP
    private function convertFrames(Imagick $source, string|array $origin, string $format, int $quality, string $background, string|array|null $destination, ?string $filename, bool $delete, array $pdfOptions, array $options): bool|array {

        $animatedFormat = in_array($format, ['gif', 'webp']);
        $mode = $options['output'] ?? ($animatedFormat ? 'animate' : 'stack');
        $quality = max(1, min(100, $quality));

        if ($mode === 'animate' && ! $animatedFormat) {
            $this->fail("The 'animate' output requires gif or webp!", 'Invalid output.', __LINE__);
        }

        $iterations = $source->getImageIterations();
        $frames = $this->selectFrames($source, $options['frames'] ?? ($animatedFormat ? 'all' : 1));

        $source->clear();

        if (count($frames) > 1 && $mode === 'animate') {

            $animation = new Imagick();

            foreach ($frames as $frame) {

                $frame->setImagePage(0, 0, 0, 0);
                $frame->setImageDispose(Imagick::DISPOSE_BACKGROUND);
                $frame->setImageFormat($format);
                $frame->setImageCompressionQuality($quality);
                $frame->setImageIterations($options['loop'] ?? $iterations);
                $animation->addImage($frame);
                $frame->clear();

            }

            $content = $animation->getImagesBlob();
            $animation->clear();

            return $this->deliverOutputs([1 => $content], $format, $mode, $origin, $destination, $filename, $delete);

        }

        // Stacked non PDF output is one tall image
        if (count($frames) > 1 && $mode === 'stack' && $format !== 'pdf') {

            $strip = new Imagick();

            foreach ($frames as $frame) {

                $frame->setImagePage(0, 0, 0, 0);
                $strip->addImage($frame);

            }

            $strip->resetIterator();
            $stack = $strip->appendImages(true);
            $strip->clear();
            $limit = ['jpg' => 65500, 'webp' => 16383, 'gif' => 65535, 'avif' => 65535][$format] ?? null;

            if ($limit !== null && $stack->getImageHeight() > $limit) {
                $this->fail("The stacked image exceeds the $format size limit, use png or fewer frames!", 'Image too large for the format.', __LINE__);
            }

            $frames = [1 => $stack];

        }

        $document = $format === 'pdf' && $mode === 'stack' ? new Imagick() : null;
        $contents = [];

        foreach ($frames as $number => $frame) {

            $frame->setImagePage(0, 0, 0, 0);
            $frame->setImageFormat('png');
            $result = $this->convertWithImagick(['blob' => $frame->getImageBlob()], $format, $quality, $background, ['data' => 'blob'], null, $pdfOptions, $document);

            if ($document === null) $contents[$number] = $result;

            $frame->clear();

        }

        if ($document !== null) {

            $contents = [1 => $document->getImagesBlob()];
            $document->clear();

        }

        return $this->deliverOutputs($contents, $format, $mode, $origin, $destination, $filename, $delete);

    }    

    // Builds a zip in a temporary file and returns its content
    private function createZip(array $contents): string {

        if ( ! class_exists('ZipArchive') ) {
            $this->fail('The zip extension is required for this output!', 'Zip not available.', __LINE__);
        }

        $path = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('imgconverter_', true) . '.zip';

        $zip = new ZipArchive();

        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
            $this->fail('Could not create the zip file!', 'Error creating the zip!', __LINE__);
        }

        try {

            foreach ($contents as $name => $data) {
                $zip->addFromString($name, $data);
            }

            $zip->close();

            $content = file_get_contents($path);

        }
        finally {
            if (is_file($path)) unlink($path);
        }

        return $content;

    }

    // MIME types accepted as input, according to the configuration
    private function getAcceptedMimeTypes(): array {

        $mimetypes = self::MIME_TYPES;

        // SVG and PostScript are only accepted when explicitly enabled
        if ( ! $this->allowSvg ) {
            $mimetypes = array_diff($mimetypes, ['image/svg+xml']);
        }

        if ( ! $this->allowPostScript ) {
            $mimetypes = array_diff($mimetypes, ['application/postscript', 'application/eps', 'application/x-eps', 'image/eps', 'image/x-eps']);
        }

        return $mimetypes;

    }

    // Joins the items of a list in one animation, every frame on a canvas of the largest size
    private function buildListAnimation(array $items, string $format, int $quality, string $background, array $pdfOptions, array $options): Imagick {

        $frames = [];
        $width = 0;
        $height = 0;

        foreach ($items as [$item, $itemPdf, $itemFrames]) {

            $source = $itemPdf === null ? $this->readFrames($item) : null;
            $still = $source === null || $source->getNumberImages() === 1;

            if ($source !== null) {
                $images = $this->selectFrames($source, $itemFrames ?? 'all');
                $source->clear();                
            }
            else if ($itemPdf !== null) {
                $images = $this->renderPdfPages($item, $background, $itemPdf);
            }
            else {

                $image = new Imagick();
                $image->readImageBlob($this->convertWithImagick($item, 'png', 100, '', ['data' => 'blob'], null, $pdfOptions));
                $images = [$image];

            }

            foreach ($images as $image) {

                // Animated frames keep their own speed, still images use the delay option
                $delay = $still ? $options['delay'] : $image->getImageDelay() * 1000 / max(1, $image->getImageTicksPerSecond());

                $frames[] = [$image, $delay];
                $width = max($width, $image->getImageWidth());
                $height = max($height, $image->getImageHeight());

            }

        }

        $color = $background === '' ? 'transparent' : 'rgb(' . implode(',', $this->cssColorToRgb($background)) . ')';
        $animation = new Imagick();

        foreach ($frames as [$image, $delay]) {

            $canvas = new Imagick();
            $canvas->newImage($width, $height, new ImagickPixel($color));
            $canvas->compositeImage($image, Imagick::COMPOSITE_OVER, intdiv($width - $image->getImageWidth(), 2), intdiv($height - $image->getImageHeight(), 2));
            $canvas->setImageFormat($format);
            $canvas->setImageCompressionQuality(max(1, min(100, $quality)));
            $canvas->setImageTicksPerSecond(100);
            $canvas->setImageDelay(max(1, (int) round($delay / 10)));
            $canvas->setImageDispose(Imagick::DISPOSE_BACKGROUND);
            $canvas->setImageIterations($options['loop'] ?? 0);
            $animation->addImage($canvas);
            $canvas->clear();
            $image->clear();

        }

        return $animation;

    }

    // Creates one PDF, GIF or WebP from a list of files (path, blob or base64)
    private function convertList(array $items, ?string $format, ?string $filename, string|array|null $destination, ?int $quality, ?bool $delete, ?string $background, ?array $pdf, ?array $animation = null): bool|array {

        // Priority: argument, then configuration, then default value
        $format      ??= $this->params['format'] ?: '';
        $filename    ??= $this->params['filename'] ?: null;
        $destination ??= $this->params['destination'] ?: null;
        $quality     ??= (int) ($this->params['quality'] ?? 100);
        $delete      ??= (bool) $this->params['delete'];
        $background  ??= $this->params['background'] ?: '';

        foreach ($this->error as $index => $key) { $this->error[$index] = ''; }

        $this->filename = null;

        $format = strtolower($format);

        $format = self::FORMATS[$format] ?? $format;

        if ( ! in_array($format, ['pdf', 'gif', 'webp']) ) {
            $this->fail('A list of files can only be converted to pdf, gif or webp!', 'Invalid format.', __LINE__);
        }

        $animationOptions = $this->mergeAnimationOptions($this->animation, $animation ?? []);

        if ($format !== 'pdf' && ! in_array(array_change_key_case($animation ?? [], CASE_LOWER)['output'] ?? null, [null, 'animate'], true)) {
            $this->fail("A list only supports the 'animate' output!", 'Invalid output.', __LINE__);
        }

        if ($filename !== null && strpbrk($filename, '/\\') !== false) {
            throw new InvalidArgumentException("The parameter \$filename cannot contain slashes.");
        }

        if ( ! extension_loaded('imagick') || ($this->library === 'gd' && $this->strict) ) {
            $this->fail('A list of files requires the Imagick library!', 'Cannot convert image!', __LINE__);
        }

        $this->brightness = max( 0, min( 255, $this->brightness ) );
        // Records the chosen library, as convert() does
        $this->resolveLibrary();
        $this->error['libraryu'] = 'Used library: Imagick';

        $pdfOptions = $this->mergePdfOptions($this->pdf, $pdf ?? []);
        $mimetypes = $this->getAcceptedMimeTypes();
        $paths = [];

        // Renumbers lists with missing indexes, as left by array_filter()
        $items = array_values($items);        

        // Every item is validated before anything is converted
        foreach ($items as $index => $item) {

            $number = $index + 1;
            $pages = null;
            $frames = null;

            // ['path' => ..., 'pages' => ...] selects pages of a PDF, 'frames' selects frames
            if (is_array($item)) {

                $item = array_change_key_case($item, CASE_LOWER);
                $pages = $item['pages'] ?? null;
                $frames = $item['frames'] ?? null;
                $item = $item['path'] ?? $item;

            }

            if (is_string($item)) {

                $item = $this->realpath($item);

                if ( ! file_exists($item) ) {
                    $this->fail("Item $number of the list does not exist!", 'File not found!', __LINE__);
                }

                $paths[] = $item;
                $mimeType = mime_content_type($item);

            }
            else if (is_array($item) && isset($item['base64'])) {

                $item = ['base64' => base64_decode($item['base64'])];
                $mimeType = $this->getDataMimeType($item['base64']);

            }
            else if (is_array($item) && isset($item['blob'])) {

                $mimeType = $this->getDataMimeType($item['blob']);

            }
            else {
                $this->fail("Item $number of the list must be a path, blob or base64!", 'Invalid array!', __LINE__);
            }

            if ( ! in_array($mimeType, $mimetypes)) {
                $this->fail("The format of item $number of the list is not accepted!", 'File format not accepted!', __LINE__);
            }

            $isPdf = $mimeType === 'application/pdf';

            if ($pages !== null && ! $isPdf) {
                $this->fail("Item $number of the list does not accept pages!", 'Invalid PDF option.', __LINE__);
            }

            if ($frames !== null) {

                if ( ! in_array($mimeType, ['image/gif', 'image/webp']) ) {
                    $this->fail("Item $number of the list does not accept frames!", 'Invalid animation option.', __LINE__);
                }

                $this->mergeAnimationOptions($this->animation, ['frames' => $frames]);

            }

            // A PDF without pages enters complete
            $options = $isPdf ? $this->mergePdfOptions($pdfOptions, ['pages' => $pages ?? 'all']) : null;

            $items[$index] = [$item, $options, $frames];

        }

        [$destination, $filename] = $this->resolveOutput($paths[0] ?? $items[0][0], $destination, $filename, $format);

        if ( ! is_array($destination) && in_array(realpath($filename), array_map('realpath', $paths), true) ) {
            $this->fail('The output would overwrite an item of the list, choose another filename!', 'Invalid output.', __LINE__);
        }

        $document = $format === 'pdf' ? new Imagick() : $this->buildListAnimation($items, $format, $quality, $background, $pdfOptions, $animationOptions);

        try {

            foreach ($format === 'pdf' ? $items : [] as [$item, $options, $frames]) {

                // Animations enter with the first frame unless others are selected
                $source = $options === null ? $this->readFrames($item) : null;

                if ($source !== null) {

                    foreach ($this->selectFrames($source, $frames ?? 1) as $frame) {

                        $frame->setImagePage(0, 0, 0, 0);
                        $frame->setImageFormat('png');
                        $this->convertWithImagick(['blob' => $frame->getImageBlob()], 'pdf', $quality, $background, ['data' => 'blob'], null, $pdfOptions, $document);
                        $frame->clear();

                    }

                    $source->clear();
                    continue;

                }

                if ($options === null) {

                    $this->convertWithImagick($item, 'pdf', $quality, $background, ['data' => 'blob'], null, $pdfOptions, $document);
                    continue;

                }

                foreach ($this->renderPdfPages($item, $background, $options) as $page) {

                    $page->setImageFormat('png');
                    $this->convertWithImagick(['blob' => $page->getImageBlob()], 'pdf', $quality, $background, ['data' => 'blob'], null, $pdfOptions, $document);
                    $page->clear();

                }

            }

            if (is_array($destination)) {

                $content = $document->getImagesBlob();
                $destination['data'] = $destination['data'] === 'blob' ? $content : base64_encode($content);

                $this->storeLibrariesAndResetErrors();

                return $destination;

            }

            $this->saveFile($filename, $document->getImagesBlob());

        }
        finally {
            $document->clear();
        }

        // Deletes the original files, except the one replaced by the PDF
        if ($delete) {

            foreach (array_unique($paths) as $path) {

                if (realpath($path) !== realpath($filename) && ! unlink($path)) {
                    $this->fail('The original file could not be deleted, please try again!', 'Original file not deleted!', __LINE__);
                }

            }

        }

        $this->storeLibrariesAndResetErrors();

        return true;

    }

    // Places the image, centred, over a canvas filled with the background colour
    private function composeImagick(Imagick $image, string $format, ImagickPixel|string $background, array $pdfOptions): Imagick {

        $width = $image->getImageWidth();
        $height = $image->getImageHeight();

        // The pdf options define the page size
        if ($format === 'pdf') {

            [$pageWidth, $pageHeight] = $this->getPdfPageSize($pdfOptions, $width, $height);

            if ($pdfOptions['resize'] && $pageWidth > 0 && $pageHeight > 0) {

                $maxWidth = $pageWidth;
                $maxHeight = $pageHeight;

                if ( ! $pdfOptions['enlarge'] ) {
                    $maxWidth = min($maxWidth, $width);
                    $maxHeight = min($maxHeight, $height);
                }

                $image->adaptiveResizeImage($maxWidth, $maxHeight, $pdfOptions['bestfit']);

            }

            $width = max($image->getImageWidth(), $pageWidth);
            $height = max($image->getImageHeight(), $pageHeight);

        }

        $canvas = new Imagick();
        $canvas->newImage($width, $height, $background);
        $canvas->setImageFormat($image->getImageFormat());

        // The resolution gives the PDF page its physical size
        if ($format === 'pdf') {
            $canvas->setImageUnits(Imagick::RESOLUTION_PIXELSPERINCH);
            $canvas->setImageResolution($pdfOptions['dpi'], $pdfOptions['dpi']);
        }        

        $x = (int) round(($width - $image->getImageWidth()) / 2);
        $y = (int) round(($height - $image->getImageHeight()) / 2);

        $canvas->compositeImage($image, Imagick::COMPOSITE_DEFAULT, $x, $y);

        return $canvas;

    }

    // Returns black for light images and white for dark ones, as [r, g, b]
    private function getAutoBackgroundImagick(Imagick $image): array {

        // Downscales a copy of the image to count fewer pixels
        $resized = clone $image;
        $resized->adaptiveResizeImage(100, 100, true);

        $width = $resized->getImageWidth();
        $height = $resized->getImageHeight();

        $colorCount = [];

        for ($x = 0; $x < $width; $x++) {

            for ($y = 0; $y < $height; $y++) {

                $color = $resized->getImagePixelColor($x, $y)->getColor();

                // Ignores fully transparent pixels
                if ($color['a'] === 0) continue;

                $hex = sprintf("%02x%02x%02x", $color['r'], $color['g'], $color['b']);

                $colorCount[$hex] = ($colorCount[$hex] ?? 0) + 1;

            }

        }

        $resized->clear();

        arsort($colorCount);

        // Uses white as the predominant color if there are no visible pixels
        $hex = (string) (array_key_first($colorCount) ?? 'ffffff');

        [$r, $g, $b] = array_map('hexdec', str_split($hex, 2));

        $brightness = 0.299 * $r + 0.587 * $g + 0.114 * $b;

        return $brightness > $this->brightness ? [0, 0, 0] : [255, 255, 255];

    }

    // Saves the image to $filename, or returns its content when $filename is null
    private function encodeImageImagick(Imagick $image, string $format, int $quality, ?string $filename): ?string {

        $image->setFormat($format);
        $image->setCompressionQuality($quality);

        if ($format === 'ico') {
        
            if ($image->getImageHeight() > 256 || $image->getImageWidth() > 256) {

                // Checking if the height or width is greater than the maximum of 256 allowed by the .ico format
                // and redefining if it is greater.
                $image->getImageHeight() > 256 ? $height = 256 : $height = $image->getImageHeight();
                $image->getImageWidth() > 256 ? $width = 256 : $width = $image->getImageWidth();

                // Setting the image proportion.
                $image->getImageHeight() >= $image->getImageWidth() ? $proportion = round($image->getImageHeight() / $image->getImageWidth(), 2) : $proportion = round($image->getImageWidth() / $image->getImageHeight(), 2);

                // Adjusting the image proportion.
                $image->getImageHeight() >= $image->getImageWidth() ? $width = round($height / $proportion) : $height = round($width / $proportion);

                $image->adaptiveResizeImage(max(1, (int) $width), max(1, (int) $height), true);

                // Liberando memória.
                unset($height);
                unset($width);
                unset($proportion);

            }

        }

        $imageBlob = $image->getImageBlob();

        // Some builds list a format but cannot write it, and return nothing
        if ((string) $imageBlob === '') {
            $this->fail("This server could not encode the image as $format!", 'Error converting the file!', __LINE__);
        }

        if ($filename === null) return $imageBlob;

        $this->saveFile($filename, $imageBlob);

        return null;

    }    

    // Converts using GD. Returns the content when the destination is an array
    private function convertWithGd(string|array $origin, ?string $mime, string $format, int $quality, string $background, string|array|null $destination, ?string $filename): ?string {
        
        if ($format === 'png') {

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

            $image = $this->loadImageGd($origin, $mime);

            imagepalettetotruecolor($image);

            imagesavealpha($image, true);
            imagealphablending($image, false);

            if ( is_array($destination) ) $filename = null;

            $imageBlob = $this->encodeImageGd($image, 'png', $quality, $filename);

            unset($image);

        } 
        else {

            $quality = max(0, min(100, $quality)); // Ensure quality is between 0 and 100

            $image = $this->loadImageGd($origin, $mime);

            imagepalettetotruecolor($image);

            // Getting the predominant color in the image to define the background color.
            // Although gif accepts transparency, it does not work with gd image, so transparency is removed.
            if ( $this->hasTransparencyTrueColor($image) ) {

                if ($format === 'gif' || !in_array($format, self::TRANSPARENT_FORMATS)) {
                   
                    $background === '' ?: $background = $this->cssColorToRgb($background);

                    $fill = $background === '' ? $this->getAutoBackgroundGd($image) : $background;

                    $width = imagesx($image);
                    $height = imagesy($image);

                    $newImage = imagecreatetruecolor($width, $height);
                    imagefill($newImage, 0, 0, imagecolorallocate($newImage, $fill[0], $fill[1], $fill[2]));

                    // Copies the image to the new image, preserving transparency
                    imagecopy($newImage, $image, 0, 0, 0, 0, $width, $height);

                    $image = $newImage;

                    unset($newImage);
                    unset($width);
                    unset($height);
                    unset($background);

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

            $imageBlob = $this->encodeImageGd($image, $format, $quality, $filename);

            unset($image);

        }

        return $imageBlob;

    }

    // Creates a GD image from a file path or from blob/base64 data
    private function loadImageGd(string|array $origin, ?string $mime): GdImage {

        if (is_array($origin)) {

            $image = imagecreatefromstring($origin['base64'] ?? $origin['blob']);

        }
        else {

            $image = match ($mime) {
                'png'  => imagecreatefrompng($origin),
                'gif'  => imagecreatefromgif($origin),
                'jpg'  => imagecreatefromjpeg($origin),
                'webp' => imagecreatefromwebp($origin),
                'avif' => imagecreatefromavif($origin),
                default => false,
            };

        }

        if ($image === false) {
            throw new RuntimeException('The Gd library could not read the image.');
        }

        return $image;

    }

    private function hasTransparencyTrueColor($image) {

        $width = imagesx($image);
        $height = imagesy($image);

        for ($y = 0; $y < $height; $y++) {

            for ($x = 0; $x < $width; $x++) {

                // Stops at the first pixel that is not fully opaque
                if ((imagecolorat($image, $x, $y) >> 24) & 0x7F) return true;

            }

        }

        return false;

    }

    // Returns black for light images and white for dark ones, as [r, g, b]
    private function getAutoBackgroundGd(GdImage $image): array {

        $width = imagesx($image);
        $height = imagesy($image);

        // Downscales the image to count fewer pixels
        $ratio = min(100 / $width, 100 / $height);
        $newWidth = max(1, (int) ($width * $ratio));
        $newHeight = max(1, (int) ($height * $ratio));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($resized, false);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $colorCount = [];

        for ($x = 0; $x < $newWidth; $x++) {

            for ($y = 0; $y < $newHeight; $y++) {

                $color = imagecolorsforindex($resized, imagecolorat($resized, $x, $y));

                // Ignores fully transparent pixels
                if ($color['alpha'] === 127) continue;

                $hex = sprintf("%02x%02x%02x", $color['red'], $color['green'], $color['blue']);

                $colorCount[$hex] = ($colorCount[$hex] ?? 0) + 1;

            }

        }

        arsort($colorCount);

        // Uses white as the predominant color if there are no visible pixels
        $hex = (string) (array_key_first($colorCount) ?? 'ffffff');

        [$r, $g, $b] = array_map('hexdec', str_split($hex, 2));

        $brightness = 0.299 * $r + 0.587 * $g + 0.114 * $b;

        return $brightness > $this->brightness ? [0, 0, 0] : [255, 255, 255];

    }

    // Saves the image to $filename, or returns its content when $filename is null
    private function encodeImageGd(GdImage $image, string $format, int $quality, ?string $filename): string {

        // Buffer necessary to get the content generated by gd image, since it is not possible to return the blob directly in a variable.
        ob_start();

        switch ($format) {

            case 'png':
                imagepng($image, null, $quality);
                break;

            case 'gif':
                imagegif($image, null);
                break;

            case 'jpg':
                imagejpeg($image, null, $quality);
                break;

            case 'webp':
                imagewebp($image, null, $quality);
                break;

            case 'avif':
                imageavif($image, null, $quality, 0);
                break;

        }

        $content = ob_get_clean();

        if ($filename !== null) {
            $this->saveFile($filename, $content);
        }

        return $content;

    }

    private function cssColorToRgb($color) {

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
            return $this->hexToRgb($color);

        // Check if the color is RGB or RGBA
        if ( preg_match('/^rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*(,\s*[\d\.]+)?\s*\)$/i', $color, $matches) )
            return [min(255, (int) $matches[1]), min(255, (int) $matches[2]), min(255, (int) $matches[3])];

        // Check if the color is HSL or HSLA
        if ( preg_match('/^hsla?\(\s*(\d+)\s*,\s*(\d+)%\s*,\s*(\d+)%\s*(,\s*[\d\.]+)?\s*\)$/i', $color, $matches) )
            return $this->hslToRgb($matches[1] % 360, min(100, (int) $matches[2]), min(100, (int) $matches[3]));

        // If the color is not recognized, return black as default
        return [0, 0, 0];

    }

    private function hexToRgb($hex) {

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

    }

    private function hslToRgb($h, $s, $l) {

        $h /= 360;
        $s /= 100;
        $l /= 100;

        if ($s == 0) {

            $r = $g = $b = $l * 255;

        }
        else {

            $q = $l < 0.5 ? $l * (1 + $s) : $l + $s - $l * $s;

            $p = 2 * $l - $q;


            $r = $this->hueToRgb($p, $q, $h + 1/3);

            $g = $this->hueToRgb($p, $q, $h);

            $b = $this->hueToRgb($p, $q, $h - 1/3);

        }

        return [round($r * 255), round($g * 255), round($b * 255)];

    }

    private function hueToRgb($p, $q, $t) {

        if ($t < 0) $t += 1;

        if ($t > 1) $t -= 1;

        if ($t < 1/6) return $p + ($q - $p) * 6 * $t;

        if ($t < 1/2) return $q;

        if ($t < 2/3) return $p + ($q - $p) * (2/3 - $t) * 6;

        return $p;

    }

    // Writes to a temporary file and renames it, so an old file is never mistaken for the new one
    private function saveFile(string $filename, string $content): void {

        $temp = dirname($filename) . DIRECTORY_SEPARATOR . '.' . uniqid('imgconverter_', true) . '.tmp';

        error_clear_last();

        $saved = $content !== ''
            && ( ! file_exists($filename) || is_writable($filename) )
            && @file_put_contents($temp, $content) === strlen($content);

        // Keeps the permissions of the file being replaced
        if ($saved && is_file($filename)) {
            @chmod($temp, fileperms($filename) & 0777);
        }

        if ( ! $saved || ! @rename($temp, $filename) ) {

            // The warning is hidden from the output, but its reason is kept for display_errors()
            $reason = error_get_last()['message'] ?? '';

            if (is_file($temp)) unlink($temp);

            $this->error['destination'] = 'Destination for the file after conversion: ' . $filename . ($reason === '' ? '' : " ($reason)");

            $this->fail('An error occurred while converting the file, please try again!', 'Error converting the file!', __LINE__);

        }

    }

    // Records the error details and throws the exception
    private function fail(string $message, string $type, int $line): void {

        $this->error['msg'] = 'Error message: ' . $message;
        $this->error['etype'] = 'Error type: ' . $type;
        $this->error['eline'] = 'Error line: ' . $line;

        throw new RuntimeException($message);

    }    

    // Keeps the libraries for getLibraries() and clears the error details
    private function storeLibrariesAndResetErrors(): void {

        $this->getLibs['chosenLibrary'] = trim(preg_replace('/^.+?:\s*/m', '', $this->error['libraryc']));
        $this->getLibs['usedLibrary'] = trim(preg_replace('/^.+?:\s*/m', '', $this->error['libraryu']));

        foreach ($this->error as $index => $key) { $this->error[$index] = ''; }

    }    

}