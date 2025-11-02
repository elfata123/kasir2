<header class="header-desktop">
    <div class="section__content section__content--p30">
        <div class="container-fluid">
            <div class="header-wrap">
                <form class="form-header" method="POST">
                    <input class="au-input au-input--xl" type="text" placeholder="Cari data & laporan...">
                    <button class="au-btn--submit" type="submit"><i class="zmdi zmdi-search"></i></button>
                </form>

                <div class="header-button">
                    <div class="account-wrap">
                        <div class="account-item clearfix js-item-menu">
                            <div class="image">
                                <img src="{{ asset('CoolAdmin/images/icon/avatar-01.jpg') }}" alt="Admin">
                            </div>
                            <div class="content">
                                <a class="js-acc-btn" href="#">Admin</a>
                            </div>
                            <div class="account-dropdown js-dropdown">
                                <div class="account-dropdown__body">
                                    <div class="account-dropdown__item">
                                        <a href="#"><i class="zmdi zmdi-account"></i>Profil</a>
                                    </div>
                                    <div class="account-dropdown__footer">
                                        <form action="{{ route('logout') }}" method="POST">@csrf
                                            <button class="btn btn-danger btn-sm w-100 text-start">
                                                <i class="zmdi zmdi-power"></i> Logout
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
