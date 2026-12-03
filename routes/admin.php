<?php
//
//Route::get('addgoods', function () {
//    Redis::set("goods_id",10);
//});
//Route::get('buygoods', function () {
//    $userid = rand(1,10);
//
//    //抢购成功用户集合key
//    $userKey = "user_by_list";
//    $goodsKey = 'goods_id';
//    //监听对应的key,事务提交之前，如果key被修改，则事务被打断
//    Redis::watch($goodsKey);
//    $goods =  Redis::get($goodsKey);
//
//    if ($goods <= 0){
//        return "已抢光";
//    }
//
//    //判断该用户是否已经抢购过
//    $smember = Redis::sismember($userKey,$userid);
//    if ($smember){
//        return "你已抢过，不可再抢";
//    }
//
//    //原子性
//    Redis::multi();//开始事务
//    Redis::decr($goodsKey);//减少库存
//
//    //将用户id添加到抢购成功用户集合中
//    Redis::sadd($userKey,$userid);
//    $result = Redis::exec();
//    //提交，判断当前的key是否被某个客户端修改了
//    if($result){
//        //操作数据库，修改商品库存销量
//
//        //创建订单信息
//        return '抢购成功！用户'.$userid;
//    }else{
//        return '抢购失败，请重试！';
//    }
//
//    var_dump($smember);die;
////    Redis::sadd($userKey,$userid);
//
//});
//Route::get('addgoods1', function () {
//    $key = 'list_goods_id';
//    // 抢购商品-个数
//    for($i = 1; $i <= 10; $i++) {
//        Redis::lpush($key, $i);
//    }
//});
//Route::get('buygoods1', function () {
//    $key = 'list_goods_id';
//    //抢购成功用户集合key
//    $userKey = "user_by_list_1";
//    $userid = rand(1,10);
//
//
//    $llen = Redis::llen($key);
//    if ($llen <= 0){
//        return "库存为空";
//    }
//    //已抢购用户id队列
//    $userListKey = 'user_goods_id';
//    //判断该用户是否已经抢购过
//    $sismember = Redis::sismember($userKey,$userid);
//    if($sismember){
//        return "你已抢过，不可再抢";
//    }
//    var_dump(Redis::smembers($userKey),$sismember);
//
////    Redis::multi();//开始事务
//    $lpop = Redis::lpop($key);
//
//    Redis::sadd($userKey,$userid);
//    Redis::hset('success', $userid,$lpop);
//
////    $result = Redis::exec();
//    return '抢购成功！用户'.$userid;
//
//
//});
//
//Route::get('job', function () {
//    \App\Jobs\ProcessPodcast::dispatch(1)->onQueue('clickQueue');
//    return 'ok';
//});
Route::middleware("throttle")->namespace("Admin")->group(function () {
    Route::get('website', 'WebsiteController@init')->name('init');


    Route::namespace("Auth")->group(function () {
        Route::post('login', 'AuthController@login')->name('login');
        Route::get('getCaptcha', 'AuthController@getCaptcha');
    });

    Route::middleware("admin")->group(function () {
        Route::get('dashboard/init', ['uses' => 'WebsiteController@dashboardInit']);
        Route::get('dashboard/member_echart', ['uses' => 'WebsiteController@memberEchart']);

        Route::get('get_province', ['uses' => 'WebsiteController@getProvince']);
        Route::get('get_city', ['uses' => 'WebsiteController@getCity']);
        Route::get('get_area', ['uses' => 'WebsiteController@getArea']);
    });

    $path = base_path('routes/admin');
    $files = scandir($path);
    foreach ($files as $file) {
        if($file != '.' && $file != '..'){
            include $path . DIRECTORY_SEPARATOR . $file;
        }
    }

});
