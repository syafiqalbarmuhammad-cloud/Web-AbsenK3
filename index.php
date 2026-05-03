<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Absensi Mahasiswa Sarjana Terapan K3</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body{background:#020617;color:#e5e7eb;font-family:Arial,sans-serif} .panel{background:#0f172a;border:1px solid #1e293b;padding:20px;border-radius:20px} input,select{background:#111827;border:1px solid #334155;color:#fff;padding:10px;border-radius:10px;width:100%} button{padding:10px 14px;border-radius:10px} th,td{padding:8px;border-bottom:1px solid #1f2937;text-align:center}
</style>
</head>
<body>
<header class="px-8 py-4 bg-slate-950 border-b border-slate-800 flex justify-between"><div><h1 class="text-2xl font-bold text-cyan-400">ABSENSI MAHASISWA SARJANA TERAPAN K3</h1><p class="text-sm text-slate-400">Integrated Academic Attendance Monitoring System</p></div><div id="liveClock"></div></header>
<section id="loginPage" class="min-h-screen flex items-center justify-center"><div class="panel w-[420px]"><h2 class="text-2xl font-bold mb-5 text-center">System Login</h2><input id="username" placeholder="Username" class="mb-3"><div class="relative mb-3"><input id="password" type="password" placeholder="Password"><button onclick="togglePass()" class="absolute right-2 top-2 bg-slate-700">👁</button></div><select id="role" class="mb-4"><option value="admin">Administrator</option><option value="user">Mahasiswa</option></select><button onclick="login()" class="w-full bg-cyan-700">Login</button><div id="loginMsg" class="mt-3 text-red-400"></div></div></section>
<section id="adminPage" class="hidden"><div class="flex min-h-screen"><aside class="w-64 bg-slate-950 p-5 space-y-3"><button onclick="showAdmin('dashboard')" class="w-full bg-slate-800 p-3 rounded">Dashboard Jadwal</button><button onclick="showAdmin('monitor')" class="w-full bg-slate-800 p-3 rounded">Monitoring Absensi</button><button onclick="logout()" class="w-full bg-slate-800 p-3 rounded">Logout</button></aside><main class="flex-1 p-6">
<div id="dashboard">
<div class="grid md:grid-cols-4 gap-4 mb-5"><div class="panel">Total Attendance<br><b id="totalHadir">0</b></div><div class="panel">Active Courses<br><b id="totalMatkul">0</b></div><div class="panel">Students Recorded<br><b id="totalMahasiswa">0</b></div><div class="panel">Academic Day<br><b id="hariNow"></b></div></div>
<div class="panel mb-5"><div class="grid md:grid-cols-4 gap-4"><input id="matkul" placeholder="Course Name"><select id="hari"><option>Senin</option><option>Selasa</option><option>Rabu</option><option>Kamis</option><option>Jumat</option><option>Sabtu</option></select><input id="dosen" placeholder="Lecturer Name"><button onclick="tambahMatkul()" class="bg-cyan-700">Tambah Jadwal</button></div></div>
<div class="panel overflow-x-auto"><table class="w-full"><thead><tr><th>No</th><th>Mata Kuliah</th><th>Hari</th><th>Dosen</th><th>Action</th></tr></thead><tbody id="jadwalTable"></tbody></table></div>
</div>
<div id="monitor" class="hidden">
<div class="panel mb-5"><div class="flex justify-between"><h3 class="text-xl font-bold">Monitoring Absensi & Dokumentasi</h3><button onclick="exportExcel()" class="bg-green-700">Export Excel</button></div><div class="grid md:grid-cols-3 gap-4 mt-4"><div>Absen Hari Ini: <span id="absenHariIni">0</span></div><div>Total Dokumentasi: <span id="totalDok">0</span></div><div>Mahasiswa Unik: <span id="unikMhs">0</span></div></div></div>
<div class="grid md:grid-cols-2 gap-5"><div class="panel"><canvas id="grafik"></canvas></div><div class="panel overflow-x-auto"><table class="w-full"><thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Kelas</th><th>Matkul</th><th>Foto</th><th>Action</th></tr></thead><tbody id="tabelAbsen"></tbody></table></div></div>
</div>
</main></div></section>
<section id="userPage" class="hidden min-h-screen flex items-center justify-center p-6"><div class="panel w-full max-w-4xl"><h2 class="text-2xl font-bold mb-5">Student Attendance Form</h2><div class="grid md:grid-cols-2 gap-4"><input id="unim" placeholder="Student ID Number"><input id="unama" placeholder="Student Full Name"><input id="ukelas" placeholder="Class / Semester"><select id="pilihMatkul"></select></div><div class="mt-5"><video id="camera" autoplay class="w-72 rounded"></video><canvas id="snap" class="hidden"></canvas><button onclick="ambilFoto()" class="bg-cyan-700 mt-3">Ambil Foto Dokumentasi</button></div><div id="preview" class="mt-3"></div><button onclick="kirimAbsen()" class="w-full bg-cyan-700 mt-4">Submit Attendance</button><button onclick="logout()" class="w-full bg-slate-700 mt-3">Logout</button><div id="msgBox" class="mt-3 text-cyan-400"></div></div></section>
<script>
let dataAbsen=JSON.parse(localStorage.getItem('dataAbsen')||'[]');
let jadwalMatkul=JSON.parse(localStorage.getItem('jadwalMatkul')||'[]');
let fotoBase=''; let chart=null;
function togglePass(){password.type=password.type==='password'?'text':'password';}
function jam(){liveClock.innerHTML=new Date().toLocaleString();hariNow.innerHTML=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][new Date().getDay()];} setInterval(jam,1000); jam();
function login(){dataAbsen=JSON.parse(localStorage.getItem('dataAbsen')||'[]');jadwalMatkul=JSON.parse(localStorage.getItem('jadwalMatkul')||'[]'); if(role.value==='admin'){ if(username.value!=='Msyqa'||password.value!=='abidkntl3321!'){loginMsg.innerHTML='Akses administrator ditolak';return;} loginPage.classList.add('hidden');adminPage.classList.remove('hidden');renderAll(); } else {loginPage.classList.add('hidden');userPage.classList.remove('hidden');renderAll();startCam();}}
function logout(){adminPage.classList.add('hidden');userPage.classList.add('hidden');loginPage.classList.remove('hidden');username.value='';password.value='';}
function showAdmin(id){dashboard.classList.add('hidden');monitor.classList.add('hidden');document.getElementById(id).classList.remove('hidden');}
function startCam(){navigator.mediaDevices.getUserMedia({video:true}).then(s=>camera.srcObject=s);}
function ambilFoto(){let c=snap.getContext('2d');snap.width=camera.videoWidth;snap.height=camera.videoHeight;c.drawImage(camera,0,0);fotoBase=snap.toDataURL('image/png');preview.innerHTML=`<img src='${fotoBase}' width='160'>`;}
function tambahMatkul(){let m=matkul.value.trim(),h=hari.value,d=dosen.value.trim(); if(!m||!d)return; jadwalMatkul.push({matkul:m,hari:h,dosen:d}); localStorage.setItem('jadwalMatkul',JSON.stringify(jadwalMatkul)); matkul.value=''; dosen.value=''; renderAll();}
function hapusMatkul(i){jadwalMatkul.splice(i,1);localStorage.setItem('jadwalMatkul',JSON.stringify(jadwalMatkul));renderAll();}
function refreshDropdown(){jadwalMatkul=JSON.parse(localStorage.getItem('jadwalMatkul')||'[]'); let html=''; jadwalMatkul.forEach(j=>{html+=`<option value='${j.matkul}'>${j.matkul} - ${j.hari} - ${j.dosen}</option>`}); pilihMatkul.innerHTML=html||'<option>Tidak ada jadwal</option>';}
function kirimAbsen(){let nim=unim.value.trim(),nama=unama.value.trim(),kelas=ukelas.value.trim(),mat=pilihMatkul.value,hari=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][new Date().getDay()]; if(!nim||!nama||!kelas||!fotoBase||mat==='Tidak ada jadwal'){msgBox.innerHTML='Lengkapi data';return;} if(dataAbsen.find(x=>x.nim===nim&&x.hari===hari)){msgBox.innerHTML='Akun ini hanya bisa 1 kali absen per hari';return;} dataAbsen.push({nim,nama,kelas,matkul:mat,hari,foto:fotoBase}); localStorage.setItem('dataAbsen',JSON.stringify(dataAbsen)); unim.value='';unama.value='';ukelas.value='';fotoBase='';preview.innerHTML='';msgBox.innerHTML='Attendance submitted'; renderAll();}
function hapusAbsen(i){dataAbsen.splice(i,1);localStorage.setItem('dataAbsen',JSON.stringify(dataAbsen));renderAll();}
function exportExcel(){let csv='No,NIM,Nama,Kelas,Mata Kuliah,Hari\n';dataAbsen.forEach((d,i)=>csv+=`${i+1},${d.nim},${d.nama},${d.kelas},${d.matkul},${d.hari}\n`);let blob=new Blob([csv]);let a=document.createElement('a');a.href=URL.createObjectURL(blob);a.download='data_absensi.csv';a.click();}
function renderAll(){refreshDropdown(); jadwalTable.innerHTML=''; jadwalMatkul.forEach((j,i)=>jadwalTable.innerHTML+=`<tr><td>${i+1}</td><td>${j.matkul}</td><td>${j.hari}</td><td>${j.dosen}</td><td><button onclick='hapusMatkul(${i})' class='bg-red-700'>Hapus</button></td></tr>`); tabelAbsen.innerHTML=''; dataAbsen.forEach((d,i)=>tabelAbsen.innerHTML+=`<tr><td>${i+1}</td><td>${d.nim}</td><td>${d.nama}</td><td>${d.kelas}</td><td>${d.matkul}</td><td><img src='${d.foto}' width='60'></td><td><button onclick='hapusAbsen(${i})' class='bg-red-700'>Hapus</button></td></tr>`); totalHadir.innerHTML=dataAbsen.length; totalMatkul.innerHTML=jadwalMatkul.length; let unik=[...new Set(dataAbsen.map(x=>x.nim))].length; totalMahasiswa.innerHTML=unik; unikMhs.innerHTML=unik; totalDok.innerHTML=dataAbsen.length; let hari=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'][new Date().getDay()]; absenHariIni.innerHTML=dataAbsen.filter(x=>x.hari===hari).length; drawChart();}
function drawChart(){if(chart)chart.destroy(); chart=new Chart(document.getElementById('grafik'),{type:'bar',data:{labels:jadwalMatkul.map(j=>j.matkul),datasets:[{data:jadwalMatkul.map(j=>dataAbsen.filter(a=>a.matkul===j.matkul).length)}]}});}
</script>
</body>
</html>