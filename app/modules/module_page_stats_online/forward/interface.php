<div class="col-md-12">
    <div class="lrweb_tb">
        <div class="servers_wrap">
            <a class="servers_button<?php if ($page == 'all') echo ' server_buttons_active'?>" href="//keylon-sq.net/stats/all/">ALL</a>
            <a class="servers_button<?php if ($page == '1') echo ' server_buttons_active'?>" href="//keylon-sq.net/stats/1/">AWP</a>
            <a class="servers_button<?php if ($page == '2') echo ' server_buttons_active'?>" href="//keylon-sq.net/stats/2/">MIRAGE</a>
        </div>
    </div>
    <div class="stats-server-block">
    <div class="stats_bg">
            <div class="icon-stats-sever">
                <i class="fa-solid fa-3"></i>
                <i class="fa-solid fa-6"></i>
                <i class="fa-solid fa-5"></i>
                д.
            </div>
            <div class="bignumber-slamedesign"><?php echo $Players_365d; ?></div>
            <div class="smalltext-slamedesigh">Новых игроков</div>
        </div>
        <div class="stats_bg">
            <div class="icon-stats-sever">
                <i class="fa-solid fa-3"></i>
                <i class="fa-solid fa-0"></i>
                д.
            </div>
            <div class="bignumber-slamedesign"><?php echo $Players_30d; ?></div>
            <div class="smalltext-slamedesigh">Новых игроков</div>
        </div>
        <div class="stats_bg">
            <div class="icon-stats-sever">
                <i class="fa-solid fa-7"></i>
                д.
            </div>
            <div class="bignumber-slamedesign"><?php echo $Players_7d; ?></div>
            <div class="smalltext-slamedesigh">Новых игроков</div>
        </div>
        <div class="stats_bg">
            <div class="icon-stats-sever">
                <i class="fa-solid fa-1"></i>
                д.
            </div>
            <div class="bignumber-slamedesign"><?php echo $Players_1d; ?></div>
            <div class="smalltext-slamedesigh">Новых игроков</div>
        </div>
    </div>
    <div class="card" style="margin-bottom:10px">
        <div class="card-block">
            <div class="card-container">
                <a>График новых игроков</a>
                <br>
                <canvas id="lineChart" height="50"></canvas>
            </div>
        </div>
    </div>
	<div class="card">
        <table class="table table-hover">
            <thead class="slame-top">
                <tr>
                    <th class="text-left">Игрок</th>
                    <th class="text-left">Название сервера</th>
                    <th class="text-right">Последний вход</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats_30 as $id => $stats):
                    $General->get_js_relevance_avatar(con_steam32to64($stats['steamid'])); ?>
                    <tr>
                        <th class="text-left pointer">
                            <a target="_blank" href="https://steamcommunity.com/profiles/<?= $stats['steamid']; ?>">
                                <img class="stats-server-avatar" id="<?= $stats['steamid'] ?>"<?= $sz_i < '20' ? 'src' : 'data-src'?>="<?= $General->getAvatar(con_steam32to64($stats['steamid']), 2 )?>">
                            </a>
                            <a target="_blank" href="https://steamcommunity.com/profiles/<?= con_steam32to64($stats['steamid']); ?>" class="stats-server-nickname"><?= htmlspecialchars($General->checkName(con_steam32to64($stats['steamid'])) ?: 'Unknown'); ?></a>
                        </th>
                        <th class="text-left"><?= $Stats->ServerName($stats["address"]); ?></th>
                        <th class="text-right"><a><?= $Stats->DateProfile($stats["first_connect"]+3600) . " (" .date('d.m.Y \в H:i:s', $stats["first_connect"]+3600) .")"; ?></a></th>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/chart.js@2.9.3/dist/Chart.min.js"></script>
<script type="text/javascript">
    var ctxL = document.getElementById("lineChart").getContext('2d');
    var myLineChart = new Chart(ctxL, 
    {
        type: 'line',
        data: {
            labels: [ <?= implode(',', array_reverse($date)); ?> ],
            datasets: [
                {           
                    label: "Новых игроков в день",
                    borderColor: [ '#ff6002' ],
                    borderWidth: 1,
                    pointBackgroundColor: [ '#ff6002' ],
                    pointHoverBackgroundColor: [ '#ff6002' ],
                    hoverBackgroundColor: [ '#ff6002' ],
                    data: [ <?= implode(',', array_reverse($count)); ?> ],
                },
            ],     
        },
        options: {
            responsive: true
        }
    });
</script>