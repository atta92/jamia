<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdmissionController extends Controller
{
    public function create(): View
    {
        return view('hifz.admission', [
            'site' => SiteSetting::current()->toSiteArray(),
            'departments' => Admission::departments(),
            'darjat' => Admission::darjat(),
            'solidHeader' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return redirect()->route('admission.create')->with('admission_success', 'آپ کا داخلہ فارم موصول ہو گیا۔');
        }

        $isDarsNizami = $request->input('department') === Admission::DEPT_DARS_NIZAMI;

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'father_name' => ['required', 'string', 'max:120'],
            'date_of_birth' => ['required', 'date', 'before:today', 'after:1940-01-01'],
            'cnic' => ['nullable', 'digits:13'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['required', 'string', 'max:1000'],
            'education' => ['required', 'string', 'max:255'],
            'department' => ['required', Rule::in(array_keys(Admission::departments()))],
            'class_requested' => [Rule::requiredIf(! $isDarsNizami), 'nullable', 'string', 'max:120'],
            'darja' => [Rule::requiredIf($isDarsNizami), 'nullable', Rule::in(Admission::activeDarjat())],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'name.required' => 'نام ضروری ہے۔',
            'father_name.required' => 'ولدیت ضروری ہے۔',
            'date_of_birth.required' => 'تاریخ پیدائش ضروری ہے۔',
            'date_of_birth.date' => 'درست تاریخ پیدائش لکھیں۔',
            'date_of_birth.before' => 'درست تاریخ پیدائش لکھیں۔',
            'date_of_birth.after' => 'درست تاریخ پیدائش لکھیں۔',
            'cnic.digits' => 'شناختی کارڈ / ب فارم نمبر صرف 13 ہندسوں پر مشتمل ہو۔',
            'address.required' => 'پتہ ضروری ہے۔',
            'education.required' => 'تعلیم ضروری ہے۔',
            'department.required' => 'شعبہ منتخب کریں۔',
            'department.in' => 'شعبہ منتخب کریں۔',
            'class_requested.required' => 'درجہ مطلوب داخلہ ضروری ہے۔',
            'darja.required' => 'درجہ منتخب کریں۔',
            'darja.in' => 'اس درجے میں فی الحال داخلہ جاری نہیں۔',
            'photo.required' => 'تصویر ضروری ہے۔',
            'photo.image' => 'صرف تصویر (JPG / PNG / WEBP) اپ لوڈ کریں۔',
            'photo.mimes' => 'صرف تصویر (JPG / PNG / WEBP) اپ لوڈ کریں۔',
            'photo.max' => 'تصویر کا سائز 3MB سے زیادہ نہ ہو۔',
        ]);

        if ($isDarsNizami) {
            $data['class_requested'] = Admission::darjat()[$data['darja']]['label'];
        }
        unset($data['darja']);

        $data['photo'] = $request->file('photo')->store('admissions', 'public');
        $data['status'] = Admission::STATUS_PENDING;
        $data['ip_address'] = $request->ip();

        Admission::create($data);

        return redirect()
            ->route('admission.create')
            ->with('admission_success', 'آپ کا داخلہ فارم کامیابی سے جمع ہو گیا۔ جلد آپ سے رابطہ کیا جائے گا۔');
    }
}
