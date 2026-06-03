@extends('layouts.public')

@section('content')



<div style="background-color: #ffffff; padding: 60px 0;">
    <div class="container text-center">
        <div class="row">
            <div class="col-lg-8 col-lg-offset-2 col-md-10 col-md-offset-1">
                <span class="text-uppercase text-muted" style="letter-spacing: 2px; font-weight: bold; font-size: 12px;">Welcome to EventMS</span>
                <h2 style="font-weight: 700; margin-top: 10px; margin-bottom: 15px; color: #333333;">Seamless Event Planning Starts Here</h2>
                <div class="center-block" style="width: 60px; height: 3px; background-color: #6f42c1; margin-bottom: 25px;"></div>
                <p class="text-muted" style="font-size: 18px; line-height: 1.6;">
                    Our platform simplifies coordination by bringing clients, venue owners, and expert service providers together onto a single, dynamic web dashboard. Track real-time booking updates, request custom decor adjustments, and secure premium caterers hassle-free.
                </p>
            </div>
        </div>
    </div>
</div>

<div style="background-color: #f8f9fa; border-top: 1px solid #e7e7e7; border-bottom: 1px solid #e7e7e7; padding: 60px 0;">
    <div class="container text-center">
        <div class="row" style="margin-bottom: 40px;">
            <div class="col-md-12">
                <h3 style="font-weight: 700; color: #333333; margin-bottom: 5px;">How It Works</h3>
                <p class="text-muted" style="font-size: 15px;">Plan your next celebration setup effortlessly in three steps</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-4" style="padding: 0 25px; margin-bottom: 30px;">
                <div class="center-block text-center shadow-sm" 
                     style="width: 60px; height: 60px; line-height: 60px; border-radius: 50%; font-weight: 700; font-size: 20px; background-color: #6f42c1; color: #ffffff; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                     1
                </div>
                <h4 style="font-weight: 700; margin-bottom: 10px; color: #333333;">Choose Base Services</h4>
                <p class="text-muted" style="font-size: 14px; line-height: 1.5;">Explore our transparently priced catalog option tracks ranging from custom wedding decor setups to event photography.</p>
            </div>
            
            <div class="col-md-4" style="padding: 0 25px; margin-bottom: 30px;">
                <div class="center-block text-center shadow-sm" 
                     style="width: 60px; height: 60px; line-height: 60px; border-radius: 50%; font-weight: 700; font-size: 20px; background-color: #6f42c1; color: #ffffff; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                     2
                </div>
                <h4 style="font-weight: 700; margin-bottom: 10px; color: #333333;">Submit Requirements</h4>
                <p class="text-muted" style="font-size: 14px; line-height: 1.5;">Specify guest catering plate totals, preferred timeline dates, and upload reference decoration photos straight away.</p>
            </div>
            
            <div class="col-md-4" style="padding: 0 25px; margin-bottom: 30px;">
                <div class="center-block text-center shadow-sm" 
                     style="width: 60px; height: 60px; line-height: 60px; border-radius: 50%; font-weight: 700; font-size: 20px; background-color: #6f42c1; color: #ffffff; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                     3
                </div>
                <h4 style="font-weight: 700; margin-bottom: 10px; color: #333333;">Track to Execution</h4>
                <p class="text-muted" style="font-size: 14px; line-height: 1.5;">Monitor request approval logs directly from your account page while our experienced operations managers coordinate backend details.</p>
            </div>
        </div>
    </div>
</div>

<div style="background-color: #ffffff; padding: 60px 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-6" style="margin-bottom: 30px;">
                <div class="text-center" style="background-color: #f9f9f9; padding: 40px; border: 1px solid #eef0f1; border-radius: 6px; min-height: 250px;">
                    <h4 style="font-weight: 700; margin-bottom: 15px; color: #333333;">Ready to Look at Packages?</h4>
                    <p class="text-muted" style="font-size: 14px; min-height: 60px; line-height: 1.6;">Check precise pricing rates for Catering, Sound Engineering, Event Photography, Banquet Halls, and Elegant Floral Arrangements.</p>
                    <div style="margin-top: 20px;">
                        <a href="{{ url('/services') }}" class="btn btn-default" style="background-color: #333333; color: #ffffff; border: none; font-weight: 500; padding: 8px 24px; border-radius: 20px;">
                            View Service Catalog &nbsp;&rarr;
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6" style="margin-bottom: 30px;">
                <div class="text-center" style="background-color: #f9f9f9; padding: 40px; border: 1px solid #eef0f1; border-radius: 6px; min-height: 250px;">
                    <h4 style="font-weight: 700; margin-bottom: 15px; color: #333333;">See Our Portfolios in Action</h4>
                    <p class="text-muted" style="font-size: 14px; min-height: 60px; line-height: 1.6;">Browse crisp, high-resolution snapshots capture galleries covering weddings, formal corporate product launches, and celebratory birthday events.</p>
                    <div style="margin-top: 20px;">
                        <a href="{{ url('/gallery') }}" class="btn btn-default" style="color: #6f42c1; border-color: #6f42c1; background: transparent; font-weight: 500; padding: 8px 24px; border-radius: 20px;">
                            Explore Work Gallery &nbsp;&rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div style="background-color: #1e1b29; color: #ffffff; padding: 60px 0;">
    <div class="container text-center">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <span style="font-family: serif; font-size: 72px; color: rgba(255,255,255,0.15); display: block; line-height: 30px; height: 30px; margin-bottom: 10px;">“</span>
                <p style="font-size: 18px; font-style: italic; font-weight: 300; line-height: 1.6; opacity: 0.9; padding: 0 15px; margin-bottom: 25px;">
                    "EventMS transformed our product launch coordination completely. The ability to input precise seating preferences, drop specific theme guidelines, and submit custom reference files saved our internal marketing wing weeks of messy back-and-forth emails!"
                </p>
                <div class="center-block" style="width: 40px; height: 2px; background-color: #6f42c1; margin-bottom: 15px;"></div>
                <h5 style="text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; color: #a88be0; margin: 0;">-Corporate Director</h5>
            </div>
        </div>
    </div>
</div>

@endsection