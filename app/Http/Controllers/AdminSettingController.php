<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    protected array $groupLabels = [
        'general'    => 'General',
        'seo'        => 'SEO & Analytics',
        'social'     => 'Social Links',
        'image'      => 'Image Processing',
        'api'        => 'API & Security',
        'mail'       => 'Mail Configuration',
        'appearance' => 'Appearance',
        'advanced'   => 'Advanced',
    ];

    protected array $groupIcons = [
        'general'    => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'seo'        => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
        'social'     => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
        'image'      => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
        'api'        => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
        'mail'       => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
        'appearance' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h8a2 2 0 002-2v-4a2 2 0 00-2-2h-3m-5 0V7m9 14V9a2 2 0 00-2-2h-2m0 0V5a2 2 0 00-2-2h-2v4',
        'advanced'   => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
    ];

    public function index()
    {
        $settings = SiteSetting::getAllGrouped();
        $groupLabels = $this->groupLabels;
        $groupIcons = $this->groupIcons;

        return view('admin.settings.index', compact('settings', 'groupLabels', 'groupIcons'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
        ]);

        foreach ($request->input('settings', []) as $key => $value) {
            $setting = SiteSetting::where('key', $key)->first();
            if (!$setting) {
                continue;
            }

            if ($setting->field_type === 'boolean') {
                $value = $value ? '1' : '0';
            }

            if ($setting->is_encrypted && ($value === '' || $value === null)) {
                continue;
            }

            $setting->update(['value' => $value]);
        }

        settings_clear_cache();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Settings updated successfully.',
            ]);
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Site settings updated successfully!');
    }

    public function regenerateSlugs()
    {
        $slugs = [
            'api_slug_compress',
            'api_slug_convert',
            'api_slug_chunk',
            'api_slug_finalize',
        ];

        foreach ($slugs as $slugKey) {
            $newSlug = bin2hex(random_bytes(8));
            SiteSetting::set($slugKey, $newSlug);
        }

        settings_clear_cache();

        return response()->json([
            'success' => true,
            'message' => 'API slugs regenerated. Update your .env or config cache to apply.',
        ]);
    }
}
