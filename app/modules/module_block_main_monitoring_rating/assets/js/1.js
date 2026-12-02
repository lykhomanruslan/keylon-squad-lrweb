let minplayers = 0,
    maxplayers = 0,
    info, players;
if (servers != 0) {
    $.ajax({
        type: 'POST',
        url: domain + "app/modules/module_block_main_monitoring_rating/includes/js_controller.php",
        data: ({
            data: servers,
            my: "yes"
        }),
        dataType: 'json',
        global: false,
        async: true,
        success: function (data) {
            for (var i = 0; i < data.length; i++) {
                info = data[i];
                players = data[i]["players"];
                minplayers += info['Players'];
                maxplayers += info['MaxPlayers'];
                document.getElementById('server-name-' + i).innerHTML = info['HostName'];
                document.getElementById('server-map-image-' + i).setAttribute("src", domain + "storage/cache/img/maps/" + data[i]['Mod'] + "/" + info['Map_image'] + ".jpg");
                document.getElementById('server-map-image-modal-' + i).setAttribute("src", domain + "storage/cache/img/maps/" + data[i]['Mod'] + "/" + info['Map_image'] + ".jpg");
                document.getElementById('server-map-pin-' + i).setAttribute("src", domain + "storage/cache/img/pins/maps/" + info['Map_Pin'] + ".png");
                document.getElementById('server-players-' + i).innerHTML = info['Players'] + "/" + info['MaxPlayers'];
                document.getElementById('server-map-' + i).innerHTML = info['Map'];

                document.getElementById('copy_btn_' + i).setAttribute("data-clipboard-text", info['ip']);
                document.getElementById('copy_btnsecond_' + i).setAttribute("data-clipboard-text", info['ip']);

                let delenie = info["Players"] / info["MaxPlayers"];
                let formula = 100 - ((delenie) * 100);
                document.getElementById("server-stroke-" + i).setAttribute("style", "stroke-dasharray: 100, 100; stroke-dashoffset: " + formula + ";");

                if (delenie <= 0.5)
                    document.getElementById("server-stroke-" + i).setAttribute("stroke", "var(--green-color)");
                else if (delenie <= 0.8)
                    document.getElementById("server-stroke-" + i).setAttribute("stroke", "var(--orange-color)");
                else if (delenie <= 1)
                    document.getElementById("server-stroke-" + i).setAttribute("stroke", "var(--red-color)");

                let map_name = info['Map'];
                let clipped_map_name = map_name.substring(map_name.search('_') + 1, map_name.length);

                document.getElementById('server-maptwo-' + i).innerHTML = clipped_map_name;

                var b = 1;
                if (players) {
                    if (players.length > 0) {
                        for (var i2 = 0; i2 < players.length; i2++) {
                            var str = '<li class="hover_mon">' +
                                '<span class="mon_player_name">' + players[i2]['Name'].replace(/[\u00A0-\u9999<>\&]/g, function (i) {
                                    return '&#' + i.charCodeAt(0) + ';';
                                }) + '</span>' +
                                '<span>' + players[i2]['Frags'] + '</span>' +
                                '<span>' + players[i2]['TimeF'] + '</span>' +
                                '</li>';
                            po = document.getElementById('players_online_' + i);
                            po.insertAdjacentHTML('beforeend', str);
                        }
                        var modal = document.getElementById('server-players-online-' + i);
                        document.getElementById('connect_server_' + i).setAttribute("href", "steam://connect/" + info['ip']);
                    } else {
                        $('.btn_connect_' + i).prop("onclick", null).off("click");
                        $('.btn_connect_' + i).attr("href", "steam://connect/" + info['ip'])
                        $('.str_connect_' + i).attr("onclick", "document.location = 'steam://connect/" + info['ip'] + "'")
                    }
                }
            }
            document.getElementById('min_players').innerHTML = minplayers;
            document.getElementById('max_players').innerHTML = maxplayers;
        }
    });

    function get_players_data(i) {
        var modal = document.getElementById('server-players-online-' + i);
        $(modal).addClass('modal_show')
    }

    function close_modal(i) {
        var modal = document.getElementById('server-players-online-' + i);
        $(modal).removeClass('modal_show')
        $('body, html').removeClass('hidescroll');
    }

    window.addEventListener("click", (e) => {
        if (event.target === document.querySelector(".modal_show")) {
            $(".modal_show").removeClass("modal_show");
            $('body, html').removeClass('hidescroll');
        }
    });
};

var copyip = new ClipboardJS('.copybtn3');
copyip.on('success', function (e) {
    noty('Адрес Скопирован', 'success', '/storage/assets/sounds/copy.mp3', 0.2);
    e.clearSelection();
});

$('.play').click(function (event) {
    $('body,html').addClass('hidescroll');
});