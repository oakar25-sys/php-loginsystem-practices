<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>私のポートフォリオ</title>
</head>
<body>
<header>
	<div class="logo">My Portfolio</div>
	<nav>
		<a href="#home">Home</a>
		<a href="My_Pofiolio.pdf" target="_blank">About</a>
		<a href="mygrades.pdf" target="_blank">Education</a>
		<a href="https://github.com/oakar25-sys/php-loginsystem-practices/blob/main/mywebsite.php">Skills</a>
		<a href="#projects">Projects</a>
		<a href="#contact">Contact</a>
		<a href="logout.php">Logout</a>

	</nav>
</header>
<br><br><br><br>

<?php
session_start();

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
	header("Location: login.php");
	exit;
}
?>
<br>

	<h2>Hello   <?= htmlspecialchars($_SESSION["username"]) ?> !</h2>
<br>


<div class="timeline">
	<div class="card">
		<h3>自己紹介</h3>
		<p style="color:gold;">
		はじめまして、私の名前は オッカーチョー と申します。
		2023年の10月1日に ミャンマーから来日しました。
		現在は、ELICビジネス＆公務員専門学校のITスキル科で学んでおります。
		どうぞよろしくお願いいたします。
		</p>
	</div>

	<div class="card">
		<h3>私の長所</h3>
		<p style="color:gold;">
		私の強みは、こつこつ努力を続けることです。新しいことを積極的に学び、
		分からないことがあっても、すぐに諦めるのではなく、
		自分で調べながら理解できるようにしています。
		</p>
	</div>

	<div class="card">
	<h3>私の短所</h3>
	<p style="color:gold;">
	私の短所は、細かいことが気になり、一つの作業に時間をかけすぎてしまうところです。
	しかし、正確さだけでなく時間配分も大切だと学びました。現在は、
	タイマーを活用し、優先順位を意識しながら効率よく作業を進めるよう心掛けています。
	</p>
	</div>
<br>
<div class="info-box">
	<h3 style="color: #4a90d9; margin-top: 0;">ITに興味を持った理由</h3>
	<p style="color: #FFD966; font-size: 17px; line-height: 1.9; margin: 0;">
		私がITに興味を持ったきっかけは、自分でWebサイトを作成したことです。
		HTMLやCSSを学びながら、思い描いたデザインが画面に形になっていく楽しさを感じました。
		その後、PHPやデータベースにも興味を持ち、ログイン機能などの簡単なシステム開発にも挑戦しました。
		分からないことは自分で調べながら学び続ける中で、
		「もっと技術を身につけ、日本で多くの人の役に立つシステムを開発したい」と考えるようになり、
		ITエンジニアを目指しています。
	</p>
</style>
</div>

<style>
.timeline {
	display: flex;
	flex-wrap: wrap;
	gap: 20px;
	justify-content: center;
}
.card {
	flex: 1 1 300px;
	max-width: 350px;
}
.info-box {
	background: linear-gradient(145deg, #1a2744, #0f1a30);
	border: 2px solid #4a90d9;
	border-radius: 15px;
	padding: 25px 30px;
	box-shadow: 0 8px 20px rgba(0,0,0,0.4);
	max-width: 800px;
	margin: 30px auto 0;
}
</style>
<br>
<div style="clear: both;text-align:center; width:100%;">
<?php
print"<table border='10' bgcolor='white' style='margin:0 auto;'>";
print"<tr>";
	print"<th colspan='7' align='center' bgcolor='blue'><font size='5'><b>シンデレラ城</b></font></th>";

print"</tr>";

print"<tr>";
	print"<td colspan='7'><img src='disney.jpg' width='300'></td>";
print"</tr>";
print"<tr align='center'>";
	print"<td><font color='red'>SUN</font></td>";
	print"<td>MON</td>";
	print"<td>TUE</td>";
	print"<td>WED</td>";
	print"<td>THU</td>";
	print"<td>FRI</td>";
	print"<td><font color='red'>SAT</font></td>";
print"<tr>";

print"<tr align='center'>";
for($i=1;$i<=7;$i++){
	print"<td>$i</td>";
	}
print"</tr>";

print"<tr align='center'>";
for($i=8;$i<=14;$i++){
	print"<td>$i</td>";
	}
print"</tr>";

print"<tr align='center'>";
for($i=15;$i<=21;$i++){
	print"<td>$i</td>";
	}
print"</tr>";

print"<tr align='center'>";
for($i=22;$i<=28;$i++){
	print"<td>$i</td>";
	}
print"</tr>";

print"</tr>";

print"<tr align='center'>";
for($i=29;$i<=31;$i++){
	print"<td>$i</td>";



	}
print"</tr>";
print"</table>";
?>
</div>
<br>
	<div align='center'>
		<a href='https://www.tokyodisneyresort.jp/tds.html'><font color='blue'>東京ディズニーのホームページへ</font></a>
	</div>	
<br>
<div class='highlight-border'>
	<img src='IMG_3001.jpeg' width='263'>
	<img src='IMG_2992.jpeg' width='264'>
	<img src='IMG_2962.jpeg' width='264'>
	<img src='IMG_2998.jpeg' width='263'>
</div>

<style>
.highlight-border:hover{
	border:3px solid green;
	transform:translateY(-10px);
	box-shadow:0 0 20px #3b82f6;

</style>
<br><br><br>
<html>
<head>
<title>期末試験の点数</title>
<style>
	td{
		color:black;
	}
	.tdc{
		color:white;
		font-size:15px;
	}
	/* 特定セルだけ太い青枠 */	
	.highlight-border{
			border:3px solid blue;
	}
</head>
</style>

<div style="clear: both;text-align:center; width:100%;">
<?php
$tf=fopen("tb243.csv","r");
print"<table border='10' style='margin:0 auto;'>";

print"<tr>";
	print"<td colspan='7' align='center' height='50' bgcolor='green'>
						<font size='6' color='white'><i>私の成績一覧票</i></font></td>";
print"</tr>";

print"<tr align='center' bgcolor='blue'>";
	print"<td class='tdc'>教師<br>番号</td>";
	print"<td class='tdc'>教師 名</td>";
	print"<td class='tdc'>他の<br>科目</td>";
	print"<td class='tdc'>IT<br>スキル科</td>";
	print"<td class='tdc'>全科<br>合計</td>";
	print"<td class='tdc'>全科<br>平均</td>";	
	print"<td class='tdc'>評 価</td>";
print"</tr>";

//初期値の設定
$maxd=0;//他の科目の最大
$maxp=0;//パソコンITの最大
$maxg=0;//全科合計の最大
$goud=0;//他の科目の合計
$goup=0;//パソコンITの合計
$sgou=0;//総合計
$gcnt=0;//合格科目
while(!(feof($tf))){
	$buf=fgets($tf,1024);
	if($buf!=null){
		$buf=chop($buf);
		list($ban,$nam,$ten1,$ten2)=explode(",",$buf);
	print"<tr align='center' bgcolor='white'>";
		print"<td>$ban</td>";
		print"<td>$nam</td>";
		print"<td>$ten1</td>";
		print"<td>$ten2</td>";
		$goud+=$ten1;
		$goup+=$ten2;
		$pgou=$ten1+$ten2;  //個人合計
		$sgou+=$pgou;  //$sgou=$sgou+$pgou;
		print"<td>$pgou</td>";
		$phei=$pgou/2;  //個人平均
		print"<td>$phei</td>";
//最大の処理
		if($ten1>=$maxd){
			$maxd=$ten1;
		}
		if($ten2>=$maxp){
			$maxp=$ten2;
		}
		if($pgou>=$maxg){
			$maxg=$pgou;
		}
//評価の処理
		if($ten1>=60 && $ten2>=60){
			print"<td><font color='green' size='3'>合格</font></td>";
			$gcnt++;  //$gcnt=$gcnt+1;
		}
		else{
			print"<td><font color='red'>不合格</font></td>";

		}
	print"</tr>";

	}
}
//最大の行
print"<tr align='center' bgcolor='gold'>";
		print"<td align='center'colspan='2'>最大</td>";
		print"<td>$maxd</td>";
		print"<td>$maxp</td>";
		print"<td>$maxg</td>";
		print"<td rowspan='2' class='highlight-border'>合格科目</td>";
		print"<td rowspan='2' class='highlight-border'>$gcnt 科</td>";
print"</tr>";
//合計の行
print"<tr align='center' bgcolor='gold'>";
		print"<td colspan='2'>合計</td>";
		print"<td>$goud</td>";
		print"<td>$goup</td>";
		print"<td>$sgou</td>";
print"</tr>";
print"</table>";
fclose($tf);
?>
</div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OAKAR KYAW | Portfolio</title>

    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>
<body>


<section id="home" class="hero">

<div class="content">

	<h3>Hello, I'm</h3>

	<h1>OAKAR KYAW</h1>

	<h2>Aspiring Software Engineer</h2>

	<p>
			Never Stop Learning Because Life Never Stops Teaching
	</p>
	<a href="https://github.com/oakar25-sys?tab=repositories" class="btn" target="_blank">View Projects</a>
			<br><br>
	<a href="mailto:oakar1162@gmail.com" class="btn2">Contact Me</a>
</div>

<div class="image">
		<img src="profile.png" alt="profile">
</div>


<style>
*{
	margin:0;
	padding:0;
	box-sizing:border-box;
	font-family:Poppins,sans-serif;
}

body{
	background:#0f172a;
	color:white;
}

header{
	display:flex;
	justify-content:space-between;
	align-items:center;
	padding:20px 10%;
	background:#111827;
	position:fixed;
	width:100%;
}

.logo{
	font-size:28px;
	color:#3b82f6;
	font-weight:bold;
}

nav a{
	color:white;
	text-decoration:none;
	margin-left:25px;
	transition:.3s;
}

nav a:hover{
	color:#3b82f6;
}

.hero{
	display:flex;
	justify-content:space-between;
	align-items:center;
	min-height:100vh;
	padding:120px 10%;
}
.content{
	width:50%;
}
	.content h3{
	font-size:25px;
}
.content h1{
	font-size:60px;
	color:#3b82f6;
}
.content h2{
	margin:15px 0;
}
.content p{
	margin-bottom:30px;
	line-height:30px;
}
.btn{
	display:inline-block;
	background:#3b82f6;
	color:white;
	padding:12px 30px;
	border-radius:30px;
	text-decoration:none;
	margin-right:10px;
}
.btn2{
	display:inline-block;
	border:2px solid #3b82f6;
	color:white;
	padding:12px 30px;
	border-radius:30px;
	text-decoration:none;
}
.btn:hover{
	background:#2563eb;
}

.btn2:hover{
	background:#3b82f6;
}
.image img{
	width:400px;
	border-radius:50%;
	border:5px solid #3b82f6;
	box-shadow:0 0 30px #3b82f6;
}
</style>
<section id="education" class="education">
<h2>Education</h2>
<div class="timeline">
	<div class="card">
	<h3>2023</h3>
	<p>SKY 日本語学校</p>
	</div>

	<div class="card">
	<h3>2025</h3>
	<p>ELICビジネス＆公務員専門学校</p>
	</div>

	<div class="card">
	<h3>JLPT</h3>
	<p>N2 Passed ?</p>
	</div>

	<div class="card">
	<h3>TOEIC</h3>
	<p>Coming Soon</p>

	</div>

	</div>

<style>
.education{
	padding:100px 10%;
	text-align:center;
}
.education h2{
	color:#3b82f6;
	font-size:40px;
	margin-bottom:50px;
}
.timeline{
	display:flex;
	justify-content:space-between;
	flex-wrap:wrap;
	gap:20px;
}
.card{
	background:#1e293b;
	width:230px;
	padding:30px;
	border-radius:15px;
	transition:.4s;

}
.card:hover{
	transform:translateY(-10px);
	box-shadow:0 0 20px #3b82f6;
}

.card h3{
	color:#3b82f6;
	margin-bottom:15px;
}

</style>
</section>
</body>
</html>
