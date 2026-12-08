/**
 * dashboard.js
 * Script yang berhubungan dengan dashboard aplikasi
 * seperti : sidebar, header, loading, modal window dsb
 * @type {[type]}
 */
// Otomatis buka modul dashboard
// MyApp.openModuleAwal('kategori',null); //<-- ini bisa, tapi (class) menu tidak active
// $('.sidebar-menu a.dashboard').click();

// Ambil userData
MyApp.userData = $.parseJSON($('#user-data').text());
var mainMenu = $('.main-sidebar .sidebar-menu a');

/**
 * Set highlight (class active) pada menu sidebar untuk module tertentu.
 * Class active hanya dipasang pada <a> menu itu sendiri, <li> induknya,
 * dan parent treeview-nya — bukan semua ancestor (menghindari class active
 * menempel di aside/body). Jika moduleId tidak terdaftar di sidebar,
 * semua highlight dibersihkan.
 * @param  {string} moduleId Nama module id seperti nama di database
 */
MyApp.setActiveMenu = function(moduleId) {
    // unselect all link dan semua treeview
    $('.main-sidebar .sidebar-menu li').removeClass('active');
    $('.main-sidebar .sidebar-menu a').removeClass('active');
    if (!moduleId) return;
    var link = $('.main-sidebar .sidebar-menu a[data-module-id="' + moduleId + '"]').first();
    if (!link.length) return;
    link.addClass('active');
    link.closest('li.menu-item').addClass('active');
    // select current parent treeview
    link.parents('li.treeview').addClass('active open');
};

mainMenu.click(function(me) {
    var moduleId = $(this).data('module-id');
    if (!moduleId) return;
    me.preventDefault();
    MyApp.setActiveMenu(moduleId);

    MyApp.openModule(moduleId)
        .done(function(e) {
            // console.log('berhasil meload modul');
        })
        .fail(function(e) {
            console.log(e);
        })
        .progress(function(e) {
            // console.log('progress: ' + e);
        });
    MyApp.menuClose();
});

var defaultDashboardMenu = mainMenu.filter(function() {
    return $(this).data('module-id') === 'dashboard';
}).first();

if (defaultDashboardMenu.length) {
    defaultDashboardMenu.trigger('click');
} else if (MyApp.openModule) {
    MyApp.openModule('dashboard');
}


// User Info
$('#user-info').on('click', function(me) {
    MyApp.openModule('userinfo');
});
 // MyApp.openModule('userinfo');
// Logout Aplikasi
$('#logout').on('click', function(me) {
    $.getJSON('loginout.php?logout=1', function(result) {
        if (result.success) {
            // window.location = 'index.php';
            location.reload();
        }
    });
    me.preventDefault();
});

MyApp.showLoading = function(msg) {
    var mask = $('#global-mask');
    mask.height($(window).height());
    mask.removeClass('hide').show();
    mask.find('.msg').html(msg || 'Loading..');
};

MyApp.hideLoading = function() {
    $('#global-mask').hide();
};

MyApp.getContentHeight = function() {
    var contentPad = $('#content-id').outerHeight() - $('#content-id').height();
    return $(window).height() - $('.main-header').height() - contentPad;
};

// Open and close right control-sidebar
MyApp.controlSidebar = {};
MyApp._cso = $.AdminLTE.options.controlSidebarOptions;
// Search source kode di dist/js/app/js bagian $.AdminLTE.controlSidebar
MyApp.controlSidebar.open = function() {
    $.AdminLTE.controlSidebar.open($(MyApp._cso.selector), MyApp._cso.slide);
};

MyApp.controlSidebar.close = function() {
    $.AdminLTE.controlSidebar.close($(MyApp._cso.selector), MyApp._cso.slide);
};

//
MyApp.controlSidebar.html = function(content) {
    return $(MyApp._cso.selector).html(content);
};


// jika menggunakan plugin bootstrap datepicker, set default format
if ($.fn.datepicker && $.fn.datepicker.defaults) {
    $.fn.datepicker.defaults.format = 'dd/mm/yyyy';
}

// // Supress alert window, change with modal window from bootstrap maybe
// (function(proxied) {
//     window.alert = function() {
//         // do something here
//         console.log(arguments);
//         // return proxied.apply(this, arguments);
//     };
// })(window.alert);


//# sourceURL=app/dashboard.js
