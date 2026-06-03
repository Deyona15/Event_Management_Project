<div style="background: linear-gradient(90deg, #1e3c72, #7b2ff7) !important; width: 100% !important; height: 70px !important; display: flex !important; justify-content: space-between !important; align-items: center !important; box-sizing: border-box !important; font-family: Arial, sans-serif !important; border-bottom: 1px solid rgba(255,255,255,0.1) !important; padding: 0 80px !important;">
    
    <div style="display: flex !important; align-items: center !important;">
        <a href="{{ url('/') }}" style="color: #ffffff !important; text-decoration: none !important; font-size: 24px !important; font-weight: bold !important;">
            EventMS
        </a>
    </div>

    <div style="display: flex !important; align-items: center !important; gap: 25px !important; font-size: 16px !important; font-weight: 500 !important;">
        
        <a href="{{ url('/') }}" style="color: #ffffff !important; text-decoration: none !important;">Home</a>
        <a href="{{ url('/about') }}" style="color: #ffffff !important; text-decoration: none !important;">About</a>
        <a href="{{ url('/gallery') }}" style="color: #ffffff !important; text-decoration: none !important;">Gallery</a>
        <a href="{{ url('/services') }}" style="color: #ffffff !important; text-decoration: none !important;">Services</a>
        <a href="{{ url('/contact') }}" style="color: #ffffff !important; text-decoration: none !important;">Contact</a>
        
        @auth
            <a href="{{ route('dashboard') }}" style="color: #facc15 !important; text-decoration: none !important; font-weight: 600 !important;">
                Dashboard
            </a>
            <span style="color: #ffffff !important; opacity: 0.5 !important;">|</span>
            <span style="color: #ffffff !important;">{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0 !important; display: inline !important;">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();" style="color: #ffffff !important; text-decoration: none !important;">
                    Log Out
                </a>
            </form>
        @else
            <a href="{{ route('login') }}" style="color: #ffffff !important; text-decoration: none !important;">Login</a>
            <a href="{{ route('register') }}" style="color: #ffffff !important; text-decoration: none !important;">Register</a>
        @endauth

    </div>

</div>