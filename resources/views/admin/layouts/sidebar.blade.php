<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
  <!--<div class="app-sidebar__user"><img class="app-sidebar__user-avatar" src="https://randomuser.me/api/portraits/men/1.jpg" alt="User Image">-->
    <div class="app-sidebar__user">
        <div>
          <p class="app-sidebar__user-name">{{ request()->user()->name}}</p>
        </div>
      </div>

  <ul class="app-menu">

    <li><a class="app-menu__item @yield('dashboard_select')" href="{{ route('admin.dashboard') }}"><i class="app-menu__icon fa fa-dashboard"></i> <span class="app-menu__label">Dashboard </span></a></li>


  <li class="treeview"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-users"> </i><span class="app-menu__label">Account Management</span><i class="treeview-indicator bi bi-chevron-right"></i></a>
      <ul class="treeview-menu">
          {{-- @if (auth()->user()->hasPermissionTo('user list')) --}}
          <li>    <a class="app-menu__item {{Request::is('user') ?'active':'';}}" href="{{ route('admin.index') }}"> <span class="app-menu__label"> <i class="app-menu__icon fa fa-users"> </i>  Admins </span> </a> </li>
          {{-- @endif --}}
          <li>    <a class="app-menu__item {{Request::is('profile') ?'active':'';}}" href="{{ route('admin.profile') }}"> <span class="app-menu__label"> <i class="app-menu__icon fa fa-user"> </i>  Profile </span> </a> </li>
          {{-- @if (auth()->user()->hasPermissionTo('permission list')) --}}
          <li>    <a class="app-menu__item {{Request::is('permission') ?'active':'';}}" href="{{ route('permission.index') }}"> <span class="app-menu__label">  <i class="app-menu__icon fa fa-file"> </i>  Permissions </span></a> </li>
          {{-- @endif --}}
          {{-- @if (auth()->user()->hasPermissionTo('role list')) --}}
          <li>    <a class="app-menu__item {{Request::is('role') ?'active':'';}}" href="{{ route('role.index') }}"> <span class="app-menu__label"> <i class="app-menu__icon fa fa-pencil-square"> </i>  Roles </span> </a> </li>
          {{-- @endif --}}
          <li>    <a class="app-menu__item {{Request::is('user') ?'active':'';}}" href="{{ route('user.index') }}"> <span class="app-menu__label"> <i class="app-menu__icon fa fa-users"> </i>  Users </span> </a> </li>

          <li>    <a class="app-menu__item {{Request::is('user') ?'active':'';}}" href="{{ route('referrals.index') }}"> <span class="app-menu__label"> <i class="app-menu__icon fa fa-users"> </i>  Referrals </span> </a> </li>


      </ul>
  </li>
      <li><a class="app-menu__item " href="{{ route('trial.requests') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label"> Trial Requests </span></a></li>
      <li><a class="app-menu__item " href="{{ route('aproved.requests') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label"> Aproved Requests </span></a></li>

    <li><a class="app-menu__item " href="{{ route('hero.edit') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label"> Hero </span></a></li>
    {{-- <li><a class="app-menu__item " href="{{ route('partner.index') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label">Partners</span></a></li> --}}
    <li><a class="app-menu__item " href="{{ route('about.edit') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label">About</span></a></li>
    {{-- <li><a class="app-menu__item " href="{{ route('benefit.index') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label">Benefit </span></a></li> --}}
    <li><a class="app-menu__item " href="{{ route('service.index') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label">Services </span></a></li>
    <li><a class="app-menu__item " href="{{ route('plan-category.index') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label">Plan Category </span></a></li>
    {{-- <li><a class="app-menu__item " href="{{ route('plan.index') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label">Plans </span></a></li> --}}
    <li><a class="app-menu__item " href="{{ route('learnings.index') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label">Learnings </span></a></li>


    <li><a class="app-menu__item " href="{{ route('video.edit') }}"> <i class="app-menu__icon fa fa-video"></i> <span class="app-menu__label"> video </span></a></li>
    <li><a class="app-menu__item " href="{{ route('promo.index') }}"> <i class="app-menu__icon fa fa-message"></i> <span class="app-menu__label"> Promo Banner </span></a></li>

  <li class="treeview"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-file"> </i><span class="app-menu__label">Pages</span><i class="treeview-indicator bi bi-chevron-right"></i></a>
      <ul class="treeview-menu">
        <li><a class="app-menu__item " href="{{ route('terms.index') }}"> <i class="app-menu__icon fa fa-file"></i> <span class="app-menu__label"> Term Section </span></a></li>
        <li><a class="app-menu__item " href="{{ route('privacys.index') }}"> <i class="app-menu__icon fa fa-file"></i> <span class="app-menu__label"> privacys Section </span></a></li>
        <li><a class="app-menu__item " href="{{ route('legals.edit') }}"> <i class="app-menu__icon fa fa-file"></i> <span class="app-menu__label"> Legal Disclaimer </span></a></li>
        <li><a class="app-menu__item " href="{{ route('risk.edit') }}"> <i class="app-menu__icon fa fa-file"></i> <span class="app-menu__label"> Risk Section </span></a></li>
        <li><a class="app-menu__item " href="{{ route('faq.index') }}"> <i class="app-menu__icon fa fa-file"></i> <span class="app-menu__label">Faq </span></a></li>
      </ul>
  </li>

  <li class="treeview"><a class="app-menu__item" href="#" data-toggle="treeview"><i class="app-menu__icon fa fa-cog"> </i><span class="app-menu__label">Settings</span><i class="treeview-indicator bi bi-chevron-right"></i></a>
      <ul class="treeview-menu">
        <li><a class="app-menu__item " href="{{ route('site_settings.edit') }}"> <i class="app-menu__icon fa fa-cog"></i> <span class="app-menu__label"> Site Settings </span></a></li>
        <li><a class="app-menu__item " href="{{ route('social-links.index') }}"> <i class="app-menu__icon fa fa-icons"></i> <span class="app-menu__label">Social Links </span></a></li>
        <li><a class="app-menu__item " href="{{ route('sendmails.edit') }}"> <i class="app-menu__icon fa fa-message"></i> <span class="app-menu__label"> Content mail </span></a></li>

      </ul>
  </li>
      <li><a class="app-menu__item " href="{{ route('messages.index') }}"> <i class="app-menu__icon fa fa-message"></i> <span class="app-menu__label"> Messages </span></a></li>

    <li><a class="app-menu__item " href="{{ route('admin.logout') }}"> <i class="app-menu__icon fa fa-sign-out"></i> <span class="app-menu__label">Logout </span></a></li>

  </ul>
</aside>
