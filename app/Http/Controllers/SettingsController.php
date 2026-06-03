<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function update(Request $request)
    {
        // These keys match the 'name' attributes in your HTML
        $securityKeys = [
            'min_password_length',
            'require_special_chars',
            'password_expiry',
            'maintenance_mode'
        ];

        foreach ($securityKeys as $key) {
            // Checkboxes/Switches: if not in request, set to 'off'
            if (in_array($key, ['require_special_chars', 'password_expiry', 'maintenance_mode'])) {
                $value = $request->has($key) ? 'on' : 'off';
            } else {
                // For the dropdown (min_password_length)
                $value = $request->input($key);
            }

            // Update the setting in your database table
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Security settings have been updated successfully!');
    }
}