<?php
empty( $Db->db_data['SourceBans'] ) && get_iframe( '012','Не найден мод - SourceBans  : /storage/cache/sessions/db.php' );

// Запрос на получение информации о админах
$res_1 = $Db->queryAll('SourceBans', 0, 0, "SELECT 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.aid, 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.authid, 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.user, 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.srv_group,
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.comment,
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.vk,
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.expired,
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.support,

                                            ( SELECT COUNT(1) FROM {$Db->db_data['SourceBans'][ 0 ]['Table']}bans WHERE aid={$Db->db_data['SourceBans'][0]['Table']}admins.aid ) AS bans_count,
                                            ( SELECT COUNT(1) FROM {$Db->db_data['SourceBans'][ 0 ]['Table']}comms WHERE aid={$Db->db_data['SourceBans'][0]['Table']}admins.aid ) AS comms_count,
                                            ( SELECT COUNT(1) FROM {$Db->db_data['SourceBans'][ 0 ]['Table']}warns WHERE arecipient={$Db->db_data['SourceBans'][0]['Table']}admins.aid and expires>unix_timestamp(now())) AS comms_warn
                                            FROM 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins 
                                            WHERE {$Db->db_data['SourceBans'][0]['Table']}admins.aid > 0  AND {$Db->db_data['SourceBans'][0]['Table']}admins.support = 1");

$res_0 = $Db->queryAll('SourceBans', 0, 0, "SELECT 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.aid, 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.authid, 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.user, 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.srv_group,
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.comment,
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.vk,
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.expired,
                                            {$Db->db_data['SourceBans'][0]['Table']}admins.support,

                                            ( SELECT COUNT(1) FROM {$Db->db_data['SourceBans'][ 0 ]['Table']}bans WHERE aid={$Db->db_data['SourceBans'][0]['Table']}admins.aid ) AS bans_count,
                                            ( SELECT COUNT(1) FROM {$Db->db_data['SourceBans'][ 0 ]['Table']}comms WHERE aid={$Db->db_data['SourceBans'][0]['Table']}admins.aid ) AS comms_count,
                                            ( SELECT COUNT(1) FROM {$Db->db_data['SourceBans'][ 0 ]['Table']}warns WHERE arecipient={$Db->db_data['SourceBans'][0]['Table']}admins.aid and expires>unix_timestamp(now())) AS comms_warn
                                            FROM 
                                            {$Db->db_data['SourceBans'][0]['Table']}admins 
                                            WHERE {$Db->db_data['SourceBans'][0]['Table']}admins.aid > 0  AND {$Db->db_data['SourceBans'][0]['Table']}admins.support = 0");

$Modules->set_page_title( $General->arr_general['short_name'] . ' : ' . $Translate->get_translate_phrase('_Admins_sb') );
$Modules->set_page_description( $General->arr_general['short_name'] . ' : ' . $Translate->get_translate_phrase('_Admins_sb') );