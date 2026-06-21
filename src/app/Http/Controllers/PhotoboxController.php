<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PhotoboxController extends Controller
{
    public function mulai()
    {
        return view('pixfin.mulai');
    }

    public function home()
    {
        return view('pixfin.home');
    }

    public function capture(Request $request)
    {
        $count = $this->validCount($request->query('count', 4));
        $layout = $request->query('layout', 'strip-4');

        return view('pixfin.capture', compact('count', 'layout'));
    }

    public function edit()
    {
        // Path ke folder public/images/frame
        $framePath = public_path('images/frame');
        $frames = [];

        // Scan folder kalau foldernya ada
        if (File::exists($framePath)) {
            $files = File::files($framePath);
            foreach ($files as $file) {
                // Ambil cuma file PNG/JPG biar aman
                if (in_array(strtolower($file->getExtension()), ['png', 'jpg', 'jpeg'])) {
                    // Masukin path-nya ke array
                    $frames[] = 'images/frame/' . $file->getFilename();
                }
            }
        }

        return view('pixfin.edit', compact('frames'));
    }

    private function validCount($raw): int
    {
        return in_array((int) $raw, [2, 3, 4, 6, 9]) ? (int) $raw : 4;
    }
}