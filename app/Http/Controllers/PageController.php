<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Banner;
use App\Models\Contact;
use App\Models\Staff;
use App\Settings\ProfileSettings;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Halaman Profil
     */
    public function profile(ProfileSettings $profile)
    {
        // Ambil banner untuk halaman profil
        $carousel = Banner::with('category')
            ->where('page_type', 'profile')
            ->get()
            ->map(function ($banner) {
                return [
                    'imgSrc' => asset("storage/{$banner->thumbnail}"),
                    'title' => $banner->title,
                    'description' => $banner->description,
                    'ctaUrl' => $banner->cta_url,
                    'ctaText' => $banner->cta_text,
                ];
            })
            ->toArray();

        // Ambil data staf, prestasi, dan kontak
        $staffs = Staff::all();
        $achievements = Achievement::all();
        $contacts = Contact::all();

        // Kirim ke view
        return view('pages.profile', compact(
            'carousel',
            'profile',
            'achievements',
            'contacts',
            'staffs'
        ));
    }

    /**
     * Halaman Photobox
     */
    public function photobox()
    {
        // Kamu bisa tambahkan data dari model kalau nanti perlu
        // misalnya: $photos = Photo::latest()->get();

        return view('pages.photobox', [
            'title' => 'Photobox',
            // 'photos' => $photos, // contoh kalau kamu ingin menambahkan data
        ]);
    }

    public function confes()
{
    return view('pages.confes', [
        'title' => 'Confession Page',
    ]);
}

}
