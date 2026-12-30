<?php
require_once __DIR__ . '/includes/functions.php'; require_login();
if(isset($_GET['download']) && $_GET['download']==='sql'){
    $pdo=db();$tables=['users','transactions','backup_files'];$out="-- MyLife Manager database backup\n-- Generated: ".date('c')."\nSET FOREIGN_KEY_CHECKS=0;\n";
    foreach($tables as $table){$out.="\nDROP TABLE IF EXISTS `$table`;\n";$create=$pdo->query("SHOW CREATE TABLE `$table`")->fetch();$out.=$create['Create Table'].";\n";$rows=$pdo->query("SELECT * FROM `$table`")->fetchAll(PDO::FETCH_NUM);foreach($rows as $row){$vals=array_map(fn($v)=>$v===null?'NULL':$pdo->quote((string)$v),$row);$out.="INSERT INTO `$table` VALUES (".implode(',',$vals).");\n";}}
    $out.="SET FOREIGN_KEY_CHECKS=1;\n";header('Content-Type: application/sql');header('Content-Disposition: attachment; filename="mylife-backup-'.date('Y-m-d').'.sql"');echo $out;exit;
}
page_header('Database Backup'); ?>
<section class="panel backup-card"><div class="backup-big-icon">◈</div><div><h2><?= e(t('Database export')) ?></h2><p class="muted"><?= e(t('Download a SQL copy of your account, transactions and backup-file records. This does not include the actual uploaded files.')) ?></p><a class="primary small-btn" href="backup.php?download=sql"><?= e(t('↓ Download SQL backup')) ?></a></div></section><section class="panel"><h3><?= e(t('Recommended backup routine')) ?></h3><ol class="steps"><li><?= e(t('Download the SQL backup regularly.')) ?></li><li><?= e(t('Download important project files from File Backup.')) ?></li><li><?= e(t('Keep copies on a separate drive or trusted cloud storage.')) ?></li><li><?= e(t('Test restoring your backup occasionally.')) ?></li></ol><div class="alert info"><?= e(t('Security note: uploaded files are stored on this computer in the uploads folder. Do not expose that folder directly on a public server.')) ?></div></section>
<?php page_footer(); ?>
