<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    /**
     * Serve images from writable directory securely
     */
    public function serveImage($path = '')
    {
        // Add uploads directory prefix
        $paramList = func_get_args();
        $fullPath = 'uploads/' . implode('/', $paramList);

        $filePath = WRITEPATH . $fullPath;

        if (!is_file($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $filePath);
        finfo_close($finfo);

        // Security check, ensure it's an image or pdf
        if (strpos($mime, 'image/') !== 0 && $mime !== 'application/pdf') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->response->setHeader('Content-Type', $mime);
        $this->response->setHeader('Cache-Control', 'max-age=86400, public');

        return $this->response->setBody(file_get_contents($filePath));
    }
}
