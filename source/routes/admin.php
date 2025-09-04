<?php
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
*/

//for login
Route::group(['prefix' => 'login'], function () {
    Route::get('/', 'Auth\LoginController@showLoginForm')->name('admin.showLoginForm');
    Route::post('/', 'Auth\LoginController@login')->name('admin.login');
});

//for forgot password
Route::group(['prefix' => 'password'], function () {
    Route::get('/forgot', 'Auth\ForgotPasswordController@showForgotPassForm')->name('password.request');
    Route::post('/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
});

// cron job for checking bookings whenever every sunday 12:00
Route::group(['prefix' => 'bookings'], function () {
    Route::get('/scan', 'BookingsController@getScanBookings')->name('admin.bookings.scan');
    Route::get('/payCleaner', 'BookingsController@getPayCleaner')->name('admin.bookings.pay');
});


Route::group(['middleware' => 'auth:admin'], function () {

    Route::get('', function () {
        return redirect('/admin/login');
    });

    Route::get('logout', 'Auth\LoginController@logout')->name('admin.logout');
    Route::get('dashboard', 'DashboardController@index')->name('admin.dashboard.index');
    Route::post('clear/checkin/notif', 'DashboardController@clearCheckinNotif')->name('clear.checkin.notif');
    Route::post('clear/emergency/cancel', 'DashboardController@clearEmergecyCancel')->name('clear.emergency.cancel');
    Route::get('password/management', 'SettingController@getPassword')->name('password.management');
    Route::post('update/password', 'SettingController@updatePassword')->name('update.password');

    // email
    Route::post('email/send', 'MailController@sendEmail')->name('admin.email.send');

    // service
    Route::group(['prefix' => 'services'], function () {
        Route::get('/', 'ServicesController@index')->name('admin.services.index');
        Route::get('/area/{id?}', 'ServicesController@index')->name('admin.services.area');
        Route::get('/getServices', 'ServicesController@getServices')->name('admin.services.services');
        Route::get('/create', 'ServicesController@showCreateForm')->name('admin.services.create');
        Route::post('/create', 'ServicesController@postCreate')->name('admin.services.create');
        Route::get('/edit/{id}', 'ServicesController@showEditForm')->name('admin.services.edit');
        Route::post('edit/{id}', 'ServicesController@postEdit')->name('admin.services.edit');
        Route::get('/delete/{id}', 'ServicesController@getDelete')->name('admin.services.delete');
    });

    // service-method
    Route::group(['prefix' => 'service-method'], function () {
        Route::get('/{service_id}', 'ServiceMethodController@index')->name('admin.service-method.index');
        Route::get('/edit/{service_id}/{id}', 'ServiceMethodController@showEditForm')->name('service-method.services.edit');
        Route::post('/edit', 'ServiceMethodController@postEdit')->name('admin.service-method.edit');
        Route::get('/delete/{id}', 'ServiceMethodController@getDelete')->name('admin.service-method.delete');
        Route::post('/create', 'ServiceMethodController@postCreate')->name('admin.service-method.create');
        Route::get('/editRate/{id}', 'ServiceMethodController@getEditRate')->name('admin.service-method.rate');
        Route::post('/saveRate', 'ServiceMethodController@postEditRate')->name('admin.service-method.rate');
        Route::get('/unit-pricing/{id}', 'ServiceMethodController@getUnit')->name('admin.service-method.unit');
        Route::get('/unit-pricing/create/{id}', 'ServiceMethodController@showCreateForm')->name('admin.service-method.create');
        Route::post('/unit-pricing/create', 'ServiceMethodController@postUnitCreate')->name('admin.service-method.create');
        Route::get('/unit-pricing/delete/{id}', 'ServiceMethodController@getUnitDelete')->name('admin.service-method.unit.delete');
        Route::post('/unit-pricing/edit', 'ServiceMethodController@postUnitEdit')->name('admin.service-method.unit.edit');
        Route::post('/unit-pricing/update-price', 'ServiceMethodController@postUnitUpdatePrice')->name('admin.service-method.unit.update-price');
        Route::get('/unit-pricing/delete-price/{id}', 'ServiceMethodController@getUnitDeletePrice')->name('admin.service-method.unit.delete-price');
        Route::post('/unit-pricing/insert-price', 'ServiceMethodController@postUnitInsertPrice')->name('admin.service-method.unit.insert-price');
    });

    // extra-addons
    Route::group(['prefix' => 'service-addons'], function () {
        Route::get('/{id}', 'ServiceAddonsController@index')->name('admin.service-addons.index');
        Route::get('/create/{id}', 'ServiceAddonsController@showCreateForm')->name('admin.service-addons.create');
        Route::post('/create', 'ServiceAddonsController@postCreate')->name('admin.service-addons.create');
        Route::post('/edit', 'ServiceAddonsController@postEdit')->name('admin.service-addons.edit');
        Route::get('/delete/{id}', 'ServiceAddonsController@getDelete')->name('admin.service-addons.delete');
        Route::post('/update-price', 'ServiceAddonsController@postUpdatePrice')->name('admin.service-addons.update-price');
        Route::get('/delete-price/{id}', 'ServiceAddonsController@getDeletePrice')->name('admin.service-addons.delete-price');
        Route::post('/insert-price', 'ServiceAddonsController@postInsertPrice')->name('admin.services-addons.insert-price');
    });

    // staff
    Route::group(['prefix' => 'staffs'], function () {
        Route::get('/', 'StaffsController@index')->name('admin.staffs.index');
        Route::get('/create', 'StaffsController@showCreateForm')->name('admin.staffs.create');
        Route::post('/create', 'StaffsController@postCreate')->name('admin.staffs.create');
        Route::get('/edit/{id}', 'StaffsController@showEditForm')->name('admin.staffs.edit');
        Route::post('/update/{id}', 'StaffsController@postEdit')->name('admin.staffs.update');
        Route::get('/view/{id}', 'StaffsController@getView')->name('admin.staffs.view');
        Route::get('/delete/{id}', 'StaffsController@getDelete')->name('admin.staffs.delete');
        Route::post('/change_password/{id}', 'StaffsController@change_password');

        // application
        Route::get('/applications', 'StaffsController@getApplications')->name('admin.staffs.applications');
        Route::get('/applicationCount', 'StaffsController@getApplicationCount')->name('admin.staffs.applicationCount');
        Route::get('/insert/{id}', 'StaffsController@showApplicationForm')->name('admin.staffs.insert');
        Route::get('/accept/{id}', 'StaffsController@showAcceptView')->name('admin.staffs.accept');

        // booking
        Route::get('/bookings/{id}', 'StaffsController@getBookings')->name('admin.staffs.bookings');
        Route::post('/bookingfilter', 'StaffsController@postBookingFilter')->name('admin.staffs.bookingfilter');

        // payslip
        Route::get('/payslips/{id}', 'StaffsController@getPayslips')->name('admin.staffs.payslips');
        Route::get('/payslips/generate/{date}', 'StaffsController@getPayslipGenerate')->name('admin.staffs.payslips.generate');
    });

    // customer
    Route::group(['prefix' => 'customer'], function () {
        Route::get('/', 'CustomerController@index')->name('admin.customer.index');
        Route::get('/create', 'CustomerController@showCreateForm')->name('admin.customer.create');
        Route::post('/create', 'CustomerController@postCreate')->name('admin.customer.create');
        Route::get('/update/{id}', 'CustomerController@showEditForm')->name('admin.customer.update');
        Route::post('/update', 'CustomerController@postUpdate')->name('admin.customer.update');
        Route::get('/delete/{id}', 'CustomerController@getDelete')->name('admin.customer.delete');
        Route::get('/messages', 'CustomerController@getMessages')->name('admin.customer.messages');
        Route::post('/sendEmail', 'CustomerController@sendEmail')->name('admin.customer.sendEmail');

        // invoice
        Route::get('/invoices/{customer}', 'CustomerController@getInvoices')->name('admin.customer.invoices.index');
        Route::get('/invoices/edit/{id}', 'CustomerController@getInvoicesEdit')->name('admin.customer.invoices.edit');
        Route::get('/invoices/delete/{id}', 'CustomerController@getInvoicesDelete')->name('admin.customer.invoices.delete');
        Route::post('/invoices/update', 'CustomerController@postInvoicesUpdate')->name('admin.customer.invoices.update');
        Route::post('/invoices-create', 'CustomerController@postInvoicesCreate')->name('admin.customer.invoices.create');
        Route::post('/invoices-pay', 'CustomerController@postInvoicesPay')->name('admin.customer.invoices.pay');

        // receipt
        Route::get('/receipts/{customer}', 'CustomerController@getReceipts')->name('admin.customer.receipts.index');
        Route::get('/receipts/edit/{id}', 'CustomerController@getReceiptsEdit')->name('admin.customer.receipts.edit');
        Route::get('/receipts/delete/{id}', 'CustomerController@getReceiptsDelete')->name('admin.customer.receipts.delete');
        Route::post('/receipts/update', 'CustomerController@postReceiptsUpdate')->name('admin.customer.receipts.update');
        Route::post('/receipts-create', 'CustomerController@postReceiptsCreate')->name('admin.customer.receipts.create');

        // credit note
        Route::get('/credits/{customer}', 'CustomerController@getCredits')->name('admin.customer.credits.index');
        Route::get('/credits/edit/{id}', 'CustomerController@getCreditsEdit')->name('admin.customer.credits.edit');
        Route::get('/credits/delete/{id}', 'CustomerController@getCreditsDelete')->name('admin.customer.credits.delete');
        Route::post('/credits/update', 'CustomerController@postCreditsUpdate')->name('admin.customer.credits.update');
        Route::post('/credits-create', 'CustomerController@postCreditsCreate')->name('admin.customer.credits.create');

        // filter for invoice, receipt, credit notes
        Route::post('/filter', 'CustomerController@postFilter')->name('admin.customer.filter');

        // booking
        Route::get('/bookings/{id}', 'CustomerController@getBookings')->name('admin.customer.bookings');
        Route::post('/bookingfilter', 'CustomerController@postBookingFilter')->name('admin.customer.bookingfilter');

        // statement
        Route::get('/statements/{id}', 'CustomerController@getStatements')->name('admin.customer.statements');
        Route::get('/statements/edit/{id}', 'CustomerController@getEditStatements')->name('admin.customer.statements-edit');
        Route::post('/statements/filter', 'CustomerController@postStatementFilter')->name('admin.customer.statements-filter');

        // create document
        Route::get('/document', 'CustomerController@showCreateDocument')->name('admin.customer.document');

        // potential customers
        Route::get('/potential', 'CustomerController@getPotentialCustomers')->name('admin.customer.potential');
        Route::get('/potential-delete/{id}', 'CustomerController@getDeletePotentialCustomer')->name('admin.customer.potential-delete');

        // Curtomer Tickets
        Route::get('/tickets', 'CustomerTicketController@index')->name('admin.customer.tickets');
        Route::get('/tickets/close/{id?}', 'CustomerTicketController@closeTicket')->name('admin.customer.tickets.close');
        Route::get('/tickets/detail/{chatid?}/{id?}', 'CustomerTicketController@getChatDetail')->name('admin.customer.tickets.detail');
        Route::post('tickets/chat/data', 'CustomerTicketController@getChatData')->name('admin.customer.tickets.chatdata');
        Route::post('tickets/chat/add', 'CustomerTicketController@addChatData')->name('admin.customer.tickets.add.chat');
    });

    // schedule
    Route::group(['prefix' => 'schedule'], function () {
        Route::get('/', 'ScheduleController@index')->name('admin.schedule.index');
        Route::post('/type', 'ScheduleController@setScheduleType')->name('admin.schedule.type');
        Route::post('/updateAvailability', 'ScheduleController@postUpdateAvailability')->name('admin.schedule.availability');
        Route::post('/saveOffDates', 'ScheduleController@saveOffDates')->name('admin.schedule.saveOffDates');
    });

    // bookings
    Route::group(['prefix' => 'bookings'], function () {

        Route::get('/', 'BookingsController@index')->name('admin.bookings.index');
        Route::get('/calendar', 'BookingsController@calendar')->name('admin.bookings.calendar');
        Route::get('/list/{date}', 'BookingsController@getBookingsByDate')->name('admin.bookings.date');
        Route::get('/addons/{order_id}', 'BookingsController@getAddons')->name('admin.bookings.addons');
        Route::get('/methods/{order_id}', 'BookingsController@getMethods')->name('admin.bookings.methods');
        Route::get('/detail/{order_id}', 'BookingsController@getDetail')->name('admin.bookings.detail');
        Route::post('/assign', 'BookingsController@postAssign')->name('admin.bookings.assign');
        Route::post('/filter', 'BookingsController@postFilter')->name('admin.bookings.filter');

        // get booking by status
        Route::get('/count', 'BookingsController@getBookingCount')->name('admin.bookings.count');

        // cancel booking
        Route::get('/cancel/{order_id}', 'BookingsController@getCancelBooking')->name('admin.bookings.cancel');
        Route::get('/cancel-booking/{order_id}/{day}/{mode}', 'BookingsController@getCancelDayBooking')->name('admin.bookings.cancel');

        // complete booking
        Route::get('/complete/{order_id}', 'BookingsController@getCompleteBooking')->name('admin.bookings.complete');
        Route::get('/complete-booking/{order_id}/{day}', 'BookingsController@getCompleteDayBooking')->name('admin.bookings.complete');

        Route::post('/send/email', 'BookingsController@sendBookingEmail')->name('admin.bookings.send.email');

        Route::post('get/cleaner/note', 'BookingsController@getCleanerNote')->name('bookings.get.cleaner.note');

        Route::get('/cancel/order/{order_id?}', 'BookingsController@cancelBooking')->name('admin.cancel.booking');
        Route::post('/cancel/repeat/order', 'BookingsController@cancelRepeatBooking')->name('admin.cancelreport.booking');
        Route::post('/edit/repeat/order', 'BookingsController@postCancelBookingDay')->name('admin.edit.booking');
    });

    // settings
    Route::group(['prefix' => 'setting'], function () {
        Route::get('/', 'SettingController@index')->name('admin.setting.index');
        Route::get('/save', 'SettingController@postSave')->name('admin.setting.save');
    });

    // Report
    Route::group(['prefix' => 'reports'], function () {

        Route::get('/', 'ReportsController@getSales')->name('admin.reports.sales');

        Route::get('/sales', 'ReportsController@getSaleList')->name('admin.reports.sales');
        Route::get('/sales/{date}', 'ReportsController@getSaleListByDate')->name('admin.reports.sales');

        Route::get('/commission', 'ReportsController@getCommissionList')->name('admin.reports.commission');
        Route::get('/commission/{date}', 'ReportsController@getCommissionListByDate')->name('admin.reports.commission');

        Route::get('/check', 'ReportsController@checkIn')->name('admin.reports.checkIn');
        Route::get('/check/{date}', 'ReportsController@checkInByDate')->name('admin.reports.checkIn');

        Route::get('/status', 'ReportsController@getStatus')->name('admin.reports.status');
        Route::get('/status/{date}', 'ReportsController@getStatusByDate')->name('admin.reports.status');

        Route::get('/cancel', 'ReportsController@getCancelList')->name('admin.reports.cancel');
        Route::get('/cancel/{date}', 'ReportsController@getCancelListByDate')->name('admin.reports.cancel');

        Route::get('/booking/reports', 'ReportsController@getBookingReports')->name('admin.booking.reports');
        Route::get('/booking/reports/{year}', 'ReportsController@getBookingReportsByYear')->name('admin.booking.reports.year');

        Route::get('/hours/reports', 'ReportsController@getHoursReports')->name('admin.hours.reports');
        Route::get('/hours/reports/{year}', 'ReportsController@getHoursReportsByYear')->name('admin.hours.reports.year');

        Route::get('/booking/duplicate', 'ReportsController@getDuplicateCount')->name('admin.duplicate.reports');
        Route::get('/booking/duplicate/{year}', 'ReportsController@getDuplicateBookingByYear')->name('admin.duplicate.reports.year');
    });

    // Area
    Route::group(['prefix' => 'area'], function () {

        Route::get('/', 'AreaController@index')->name('admin.area.index');
        Route::post('/save', 'AreaController@save')->name('admin.area.save');
        Route::post('/delete', 'AreaController@delete')->name('admin.area.delete');
        Route::post('/add', 'AreaController@add')->name('admin.area.add');
    });

    // postcode
    Route::group(['prefix' => 'postcode'], function () {
        Route::get('/', 'PostCodeController@index')->name('admin.postcode.index');
        Route::post('store', 'PostCodeController@store')->name('admin.postcode.store');
        Route::get('delete', 'PostCodeController@delete')->name('admin.postcode.delete');
    });

    // Allocation
    Route::group(['prefix' => 'allocation'], function () {
        Route::get('/', 'AllocationController@index')->name('admin.allocation.index');
        Route::get('create', 'AllocationController@create')->name('admin.allocation.create');
        Route::post('store', 'AllocationController@store')->name('admin.allocation.store');
        Route::get('edit/{id}', 'AllocationController@edit')->name('admin.allocation.edit');
        Route::post('update', 'AllocationController@update')->name('admin.allocation.update');
        Route::get('delete/{id}', 'AllocationController@delete')->name('admin.allocation.delete');
    });

    // Voucher code
    Route::group(['prefix' => 'voucher'], function () {

        Route::get('/', 'VoucherController@index')->name('admin.voucher.index');
        Route::get('/create', 'VoucherController@showCreateForm')->name('admin.voucher.create');
        Route::post('/new', 'VoucherController@postCreate')->name('admin.voucher.update');
        Route::get('/edit/{id}', 'VoucherController@showEditForm')->name('admin.voucher.edit');
        Route::get('/delete/{id}', 'VoucherController@getDelete')->name('admin.voucher.delete');
        Route::post('/update', 'VoucherController@postUpdate')->name('admin.voucher.update');
    });
});
