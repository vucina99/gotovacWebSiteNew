<?php

namespace App\Http\Controllers;

use App\Http\Requests\ConsultationReservation;
use App\Http\Requests\ContactValidate;
use App\Http\Resources\BlogListResource;
use App\Mail\SendGotovacMail;
use App\Models\Blog;
use App\Models\Consultation;
use App\Traits\StatusCode;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class IndexController extends Controller
{
    use StatusCode;
    public function index()
    {
        $blogsData = Blog::with("blogCategory")->activeBlog()->orderByDesc("date" , "desc")->take(3)->get();
        $blogs = BlogListResource::collection($blogsData);
        return view('index' , compact("blogs"));
    }

    public function contact()
    {
        return view("pages.contact");
    }
    public function tariff()
    {
        return view("pages.tarifa");
    }

    public function consultation()
    {
        return view("pages.consultation");
    }


    public function allowanceCalculator()
    {
        return redirect("/");
        return view("pages.calculator");
    }

    public function gallery()
    {
        return view("pages.gallery");
    }

    public function europeanAccidentReports()
    {
        return view("car_accident_pages.ear");
    }
    public function casco()
    {
        return view("car_accident_pages.casco");
    }
    public function walk()
    {
        return view("car_accident_pages.walker");
    }
    public function publicTransport()
    {
        return view("car_accident_pages.publicTransport");
    }
    public function deathCases()
    {
        return view("car_accident_pages.deathCases");

    }
    public function vehicleDamage()
    {
        return view("car_accident_pages.vehicleDamage");

    }
    public function truckDamage()
    {
        return view("car_accident_pages.truckDamage");

    }
    public function physicalInjuries()
    {
        return view("car_accident_pages.physicalInjuries");

    }

    public function flightDelays()
    {
        return view("car_accident_pages.flightDelays");
    }
    public function carAccident()
    {
        return view("car_accident_pages.carAccident");
    }
    public function monthlyAnnuity()
    {
        return view("car_accident_pages.monthlyAnnuity");

    }
    public function workPlaceInjures()
    {
        return view("car_accident_pages.workPlaceInjures");

    }
    public function damagesTypes()
    {
        return view("car_accident_pages.typesDamage");
    }
    public function motociklesDamage()
    {
        return view("car_accident_pages.motociklesDamage");
    }
    public function divorce()
    {
        return view("car_accident_pages.divorce");

    }
    public function contactGotovac(ContactValidate $request)
    {
        $backTo = ContactValidate::safeReturnUrl();

        try {
            $response = Http::asForm()->timeout(10)->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret'   => config('services.recaptcha.secret_key'),
                    'response' => $request->input('g-recaptcha-response'),
                    'remoteip' => $request->ip(),
                ]
            );
            $verified = $response->successful() && $response->json('success');
        } catch (ConnectionException $e) {
            report($e);
            $verified = false;
        }

        if (! $verified) {
            return redirect()
                ->to($backTo)
                ->withInput()
                ->withErrors(['g-recaptcha-response' => __('validation.recaptcha')]);
        }

        Mail::to("advgotovac@gmail.com")->send(new SendGotovacMail($request->name, $request->subject, $request->email, $request->message));

        return  redirect()
            ->to($backTo)->with('success',  __("index.uspesno slanje poruke"));
    }

    public function consultationReservation( ConsultationReservation $request)
    {
        Consultation::create([
            "name" => $request->name,
            "email" => $request->email,
            "phone" => $request->number,
            "message" => $request->message,
            "date_time" => $request->date_time
        ]);

        return $this->success( 201 , "New row has been added successfully");
    }

    public function sitemap()
    {
        $base = rtrim(config('seo.base_url'), '/');
        $pages = ['/' => ['weekly', '1.0']];
        foreach (config('site.traffic_services') as $service) {
            $pages[$service['url']] = ['monthly', '0.9'];
        }
        $pages += [
            '/advokat-za-razvod-braka' => ['monthly', '0.9'],
            '/advokatska-tarifa' => ['monthly', '0.7'],
            '/online-konsultacije' => ['monthly', '0.7'],
            '/kontakt' => ['yearly', '0.7'],
            '/galerija' => ['yearly', '0.5'],
            '/blog' => ['weekly', '0.7'],
        ];

        $urls = [];
        foreach ($pages as $path => [$changefreq, $priority]) {
            $urls[] = ['loc' => $base . ($path === '/' ? '/' : $path), 'lastmod' => null, 'changefreq' => $changefreq, 'priority' => $priority];
        }

        $posts = Blog::where('is_active', true)->whereNotNull('slug_sr')->where('slug_sr', '!=', '')->orderByDesc('date')->get(['slug_sr', 'updated_at', 'date']);
        foreach ($posts->unique('slug_sr') as $post) {
            $urls[] = [
                'loc' => $base . '/blog/objava/' . $post->slug_sr,
                'lastmod' => optional($post->updated_at ?? $post->date)->toDateString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function changeLanguage($lang)
    {
        $allowedLang = ["sr" , "en"];
        if(in_array($lang , $allowedLang)){
            session()->put("language" , $lang);
        }
        return back();
    }

}
