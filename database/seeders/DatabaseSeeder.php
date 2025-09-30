<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\AboutDetail;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();
        $email = 'admin@gmail.com';
        $user = User::where('email',$email)->first();
        if (!$user){
            User::create([
                'id'=>1,
                'name' =>'Super Admin',
                'email'     =>'admin@gmail.com',
                'password'  =>bcrypt('admin@gmail.com'),
                'image'  =>'admin/1745212526.ico',
            ]);
        }

        /* Setting */
        $sitting = Setting::find(1);
        if (!$sitting){
            \App\Models\Setting::create([
                'id' => 1,
                'website_name' => 'তারিফ ওভারসিজ লিমিটেড',
                'website_title' => 'তারিফ ওভারসিজ লিমিটেড – দেশসেরা ভিসা কন্সালটেন্সি ও বৈদিশিক কর্মসংস্থান সহায়ক কোম্পানি',
                'header_phone' => '০৯৬১৩৮২৪১৪১',
                'footer_phone' => '০৯৬১৩৮২৪১৪১, 01896-051379',
                'email' => 'info@tarifoverseas.com.bd',
                'address' => '7th floor, Al-faruk air international, 30 Purana Paltan, Dhaka 1000',
                'office_hour' => 'শনিবার - বৃহস্পতিবার ( সকাল ৯ টা - বিকাল ৫ টা পর্যন্ত )',
                'footer_copyright' => '© Tarif Overseas. 2025 . All Rights Reserved And Developed By Tanvir Hasan Nahid',
            ]);
        }
        /* About Details */
        $sitting = AboutDetail::find(1);
        if (!$sitting){
            \App\Models\AboutDetail::create([
                'id' => 1,
                'about_us' => 'তারিফ ওভারসিজ লিমিটেড – দেশসেরা ভিসা কন্সালটেন্সি ও বৈদিশিক কর্মসংস্থান সহায়ক কোম্পানি',
                'mission' => 'তারিফ ওভারসিজ লিমিটেড – দেশসেরা ভিসা কন্সালটেন্সি ও বৈদিশিক কর্মসংস্থান সহায়ক কোম্পানি',
                'vision' => 'তারিফ ওভারসিজ লিমিটেড – দেশসেরা ভিসা কন্সালটেন্সি ও বৈদিশিক কর্মসংস্থান সহায়ক কোম্পানি',
                'goal' => 'তারিফ ওভারসিজ লিমিটেড – দেশসেরা ভিসা কন্সালটেন্সি ও বৈদিশিক কর্মসংস্থান সহায়ক কোম্পানি',
            ]);
        }
    }
}
