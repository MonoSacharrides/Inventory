<nav class="sidebar">
  <div class="logo d-flex justify-content-between">
    <a href="{{ url('/') }}"><img src="{{ asset('img/logo.png') }}" alt=""></a>
    <div class="sidebar_close_icon d-lg-none">
      <i class="ti-close"></i>
    </div>
  </div>
  <ul id="sidebar_menu">
    <li class="">
      <a href="{{ url('/') }}" aria-expanded="false">
        <img src="{{ asset('img/1.svg') }}" alt="">
        <span>Dashboard</span>
      </a>
    </li>
    
    <li class="">
      <a href="{{ url('/products') }}" aria-expanded="false">
        <img src="{{ asset('img/2.svg') }}" alt="">
        <span>Products</span>
      </a>
    </li>

    <li class="">
      <a href="{{ url('/products') }}" aria-expanded="false">
        <img src="{{ asset('img/2.svg') }}" alt="">
        <span>Inventory</span>
      </a>
    </li>

    <hr>

    <li class="">
      <a href="javascript:void(0);" aria-expanded="false">
        <span>Stocks</span>
      </a>
    </li>   

    <li class="">
      <a href="{{ route('stocks.stocks_in') }}" aria-expanded="false">
        <img src="{{ asset('img/2.svg') }}" alt="">
        <span>Stock In</span>
      </a>
    </li>

    <li class="">
      <a href="{{ url('/stocks') }}" aria-expanded="false">
        <img src="{{ asset('img/2.svg') }}" alt="">
        <span>Stock Out</span>
      </a>
    </li>

    <li class="">
      <a href="{{ url('/') }}" aria-expanded="false">
        <img src="{{ asset('img/2.svg') }}" alt="">
        <span>Requests</span>
      </a>
    </li>
    
    <hr>

    <li class="">
      <a href="javascript:void(0);" aria-expanded="false">
        <span>System</span>
      </a>
    </li>   

    <li class="">
      <a href="{{ url('users') }}" aria-expanded="false">
        <img src="{{ asset('img/2.svg') }}" alt="">
        <span>Users</span>
      </a>
    </li>
    
  </ul>
</nav>




