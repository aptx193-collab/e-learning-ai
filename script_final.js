// ======================== DATA PERTANYAAN ========================
const questions = [
  {
    text: "Saya merasa lebih mudah menangkap informasi ketika disajikan dalam bentuk diagram atau grafik visual.",
    options: {
      "Diagram/Grafik": "visual",
      "Penjelasan lisan": "auditory",
      "Teks deskriptif": "reading",
      "Praktik langsung": "kinesthetic",
    },
  },
  {
    text: "Dalam proses belajar, saya lebih nyaman mendengarkan penjelasan dari pada harus membaca buku teks.",
    options: {
      "Mendengarkan audio": "auditory",
      "Melihat video": "visual",
      "Membaca modul": "reading",
      "Mencoba sendiri": "kinesthetic",
    },
  },
  {
    text: "Saya cenderung membuat catatan berwarna-warni atau peta pikiran (mind map) untuk mengorganisir ide.",
    options: {
      "Mind map warna": "visual",
      "Catatan panjang": "reading",
      "Rekaman suara": "auditory",
      "Post-it di dinding": "kinesthetic",
    },
  },
  {
    text: "Saya lebih mengingat suatu hal dengan cara mempraktikkannya secara langsung, bukan sekadar teori.",
    options: {
      "Praktik langsung": "kinesthetic",
      "Mendengarkan cerita": "auditory",
      "Membaca ulang": "reading",
      "Melihat contoh gambar": "visual",
    },
  },
  {
    text: "Saya senang membaca buku, artikel, atau jurnal untuk memahami konsep-konsep baru.",
    options: {
      "Membaca teks": "reading",
      "Mendengarkan podcast": "auditory",
      "Melihat infografis": "visual",
      "Belajar sambil praktek": "kinesthetic",
    },
  },
  {
    text: "Saya lebih cepat paham ketika instruktur memberikan contoh nyata atau simulasi yang bisa langsung diamati.",
    options: {
      "Simulasi nyata": "kinesthetic",
      "Contoh gambar": "visual",
      "Studi kasus tertulis": "reading",
      "Diskusi kelompok": "auditory",
    },
  },
  {
    text: "Saya merasa terbantu jika ada teks atau subtitle saat menonton video pembelajaran.",
    options: {
      "Teks/subtitle": "reading",
      "Visual tanpa teks": "visual",
      "Audio narasi": "auditory",
      "Interaksi klik": "kinesthetic",
    },
  },
  {
    text: "Saya suka belajar sambil mendengarkan musik atau mengikuti diskusi ringan.",
    options: {
      "Diskusi/musik": "auditory",
      "Membaca sendiri": "reading",
      "Menggambar": "visual",
      "Bergerak/berjalan": "kinesthetic",
    },
  },
];

let currentUserId = null;
let currentActivityId = null;
let currentStyleTarget = null;
let currentQuizQuestions = null;

// ======================== HELPER: FETCH DENGAN ERROR HANDLING ========================
async function fetchJSON(url, options = {}) {
  console.log(`📡 Fetch: ${url}`);
  const response = await fetch(url, options);
  if (!response.ok) {
    const errorText = await response.text();
    throw new Error(`HTTP ${response.status}: ${errorText.substring(0, 200)}`);
  }
  return await response.json();
}

// ======================== HELPER: AMBIL GAYA BELAJAR SAAT INI ========================
function getCurrentStyle() {
  const resultDetailText =
    document.getElementById("resultDetail")?.innerText || "";
  if (resultDetailText.includes("VISUAL")) return "visual";
  if (resultDetailText.includes("AUDITORY")) return "auditory";
  if (resultDetailText.includes("READING")) return "reading";
  if (resultDetailText.includes("KINESTHETIC")) return "kinesthetic";
  return "reading";
}

// ======================== GENERATE KUESIONER ========================
function generateQuestions() {
  const container = document.getElementById("questions-container");
  if (!container) {
    console.error("Element #questions-container tidak ditemukan");
    return;
  }
  container.innerHTML = "";
  questions.forEach((q, idx) => {
    const div = document.createElement("div");
    div.className = "question";
    div.innerHTML = `<p><strong>${idx + 1}. ${q.text}</strong></p>`;
    for (const [label, value] of Object.entries(q.options)) {
      div.innerHTML += `
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="q${idx}" value="${value}" id="q${idx}_${label.replace(/\s/g, "")}">
                    <label class="form-check-label" for="q${idx}_${label.replace(/\s/g, "")}">${label}</label>
                </div>
            `;
    }
    container.appendChild(div);
  });
  console.log("Kuesioner siap");
}

// ======================== UNDUH FILE TEKS ========================
function downloadTxt(content, filename) {
  const blob = new Blob([content], { type: "text/plain" });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = filename;
  link.click();
  URL.revokeObjectURL(link.href);
}

// ======================== TAMPILKAN KONTEN AKTIVITAS & FORM NILAI ========================
function tampilkanKonten(activityId, styleTarget, tipe, url) {
  currentActivityId = activityId;
  currentStyleTarget = styleTarget;

  const kontenDiv = document.getElementById("kontenAktivitas");
  const performaForm = document.getElementById("performaForm");
  if (!kontenDiv || !performaForm) return;

  kontenDiv.innerHTML = "";
  performaForm.innerHTML = "";

  // Tombol buka link yang sama untuk semua tipe
  const btnBukaLink = `<a href="${url}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm mb-2"><i class="fas fa-external-link-alt me-1"></i> 🔗 Buka Link Aktivitas</a>`;

  // Tampilkan konten sesuai tipe
  if (tipe === "video") {
    kontenDiv.innerHTML = `
      <div class="border p-2 rounded">
        ${btnBukaLink}
        <div class="ratio ratio-16x9">
          <iframe src="${url}" allowfullscreen></iframe>
        </div>
      </div>
    `;
  } else if (tipe === "teks") {
    kontenDiv.innerHTML = `
      <div class="border p-2 rounded">
        ${btnBukaLink}
        <iframe src="${url}" width="100%" height="400" style="border:none"></iframe>
        <textarea id="ringkasan" class="form-control mt-2" rows="4" placeholder="Tulis ringkasanmu..."></textarea>
        <button id="unduhRingkasan" class="btn btn-secondary btn-sm mt-1">📥 Unduh Ringkasan</button>
      </div>
    `;
    // Event listener untuk unduh ringkasan
    setTimeout(() => {
      document.getElementById("unduhRingkasan")?.addEventListener("click", () => {
        const txt = document.getElementById("ringkasan").value;
        if (txt.trim()) downloadTxt(txt, "ringkasan.txt");
        else alert("Tulis ringkasan terlebih dahulu");
      });
    }, 100);
  } else if (tipe === "praktik") {
    kontenDiv.innerHTML = `
      <div class="border p-2 rounded">
        ${btnBukaLink}
        <p class="text-muted small mb-2">Link: ${url}</p>
        <textarea id="pengalaman" class="form-control mt-2" rows="4" placeholder="Ceritakan pengalaman praktikmu..."></textarea>
        <button id="unduhPengalaman" class="btn btn-secondary btn-sm mt-1">📥 Unduh Pengalaman</button>
      </div>
    `;
    setTimeout(() => {
      document.getElementById("unduhPengalaman")?.addEventListener("click", () => {
        const txt = document.getElementById("pengalaman").value;
        if (txt.trim()) downloadTxt(txt, "pengalaman.txt");
        else alert("Tulis pengalaman terlebih dahulu");
      });
    }, 100);
  }

  // Form penilaian performa
  performaForm.innerHTML = `
    <div class="mt-3 p-3 bg-light rounded">
      <label class="form-label"><strong>📊 Beri nilai performa aktivitas ini (0-100):</strong></label>
      <div class="input-group">
        <input type="number" id="skorPerforma" class="form-control" min="0" max="100" value="" placeholder="0-100">
        <button id="submitPerformaBtn" class="btn btn-primary">Kirim & Update Profil AI</button>
      </div>
    </div>
  `;

  // Event listener untuk submit performa
  setTimeout(() => {
    document.getElementById("submitPerformaBtn")?.addEventListener("click", async () => {
      const skorInput = document.getElementById("skorPerforma");
      const skor = parseFloat(skorInput.value);

      if (isNaN(skor) || skor < 0 || skor > 100) {
        alert("Masukkan nilai antara 0 sampai 100.");
        return;
      }

      const summary =
        document.getElementById("ringkasan")?.value ||
        document.getElementById("pengalaman")?.value ||
        "";
      if (!currentUserId) {
        alert("User ID tidak ditemukan, refresh halaman");
        return;
      }
      try {
        const dataAI = await fetchJSON(
          "https://backend-nodejs-production-12a9.up.railway.app/update_performance",
          {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
              userId: currentUserId,
              activity_id: currentActivityId,
              score_performance: skor,
              old_style: currentStyleTarget,
            }),
          },
        );
        if (!dataAI.success)
          throw new Error(dataAI.message || "Respons AI tidak sukses");

        fetch("save_activity.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            userId: currentUserId,
            activity_id: currentActivityId,
            score_performance: skor,
            style_before: currentStyleTarget,
            summary: summary,
          }),
        }).catch((e) => console.warn("Gagal menyimpan log aktivitas"));

        alert(
          `✅ Profil diperbarui! Gaya baru: ${dataAI.new_learning_style.toUpperCase()}`,
        );
        if (document.getElementById("ringkasan"))
          document.getElementById("ringkasan").value = "";
        if (document.getElementById("pengalaman"))
          document.getElementById("pengalaman").value = "";
        skorInput.value = "";
      } catch (err) {
        alert("❌ Gagal update performa: " + err.message);
        console.error(err);
      }
    });
  }, 100);
}

// ======================== ANALISIS GAYA BELAJAR ========================
async function analisisGayaBelajar() {
  if (!currentUserId) {
    alert("User ID tidak ditemukan. Silakan refresh halaman.");
    return;
  }
  const answers = [];
  for (let i = 0; i < questions.length; i++) {
    const selected = document.querySelector(`input[name="q${i}"]:checked`);
    if (!selected) {
      alert(`Jawab pertanyaan ${i + 1} terlebih dahulu.`);
      return;
    }
    answers.push(selected.value);
  }

  const resultArea = document.getElementById("resultArea");
  const resultDetail = document.getElementById("resultDetail");
  resultArea.style.display = "block";
  resultDetail.innerHTML = "<p>🤖 AI sedang menganalisis...</p>";
  document.getElementById("rekomendasiAktivitas").innerHTML = "";
  document.getElementById("kontenAktivitas").innerHTML = "";
  document.getElementById("performaForm").innerHTML = "";

  try {
    const data = await fetchJSON(
      "https://backend-nodejs-production-12a9.up.railway.app/analyze",
      {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ answers, userId: currentUserId }),
      },
    );
    if (data.success) {
      resultDetail.innerHTML = `
                <p><strong>Gaya Belajar Utama:</strong> ${data.learning_style.toUpperCase()}</p>
                <p>Skor: Visual ${data.scores.visual}, Auditory ${data.scores.auditory}, Reading ${data.scores.reading}, Kinesthetic ${data.scores.kinesthetic}</p>
            `;

      const rekomDiv = document.getElementById("rekomendasiAktivitas");
      if (data.activities && data.activities.length > 0) {
        let recHtml = `<h5>📌 Rekomendasi Aktivitas:</h5><ul class="list-group">`;
        data.activities.forEach((act) => {
          recHtml += `<li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>${act.title}</strong> (${act.type})
                        <button class="btn btn-sm btn-outline-primary ambilAktivitasBtn" 
                            data-id="${act.id}" 
                            data-style="${act.style_target}" 
                            data-type="${act.type}" 
                            data-url="${act.content_url}">
                            Ambil Aktivitas
                        </button>
                    </li>`;
        });
        recHtml += `</ul>`;
        rekomDiv.innerHTML = recHtml;
        document.querySelectorAll(".ambilAktivitasBtn").forEach((btn) => {
          btn.addEventListener("click", () => {
            tampilkanKonten(
              btn.dataset.id,
              btn.dataset.style,
              btn.dataset.type,
              btn.dataset.url,
            );
          });
        });
      } else {
        rekomDiv.innerHTML =
          '<p class="text-danger">Tidak ada rekomendasi aktivitas. Silakan hubungi admin untuk menambahkan aktivitas.</p>';
      }

      fetch("save_result.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          userId: currentUserId,
          learning_style: data.learning_style,
          scores: data.scores,
        }),
      }).catch((e) => console.warn("Gagal simpan ke PHP:", e));
    } else {
      resultDetail.innerHTML = `<p>❌ Error: ${data.message || "Respons tidak valid"}</p>`;
    }
  } catch (err) {
    resultDetail.innerHTML = `<p>❌ Gagal terhubung ke AI server. ${err.message}</p>`;
    console.error(err);
  }
}

// ======================== GENERATE QUIZ DENGAN AI ========================
async function generateQuiz() {
  const topic = document.getElementById("quizTopic").value.trim();
  const numQuestions = parseInt(document.getElementById("quizCount").value);
  if (!topic) {
    alert("Masukkan topik terlebih dahulu");
    return;
  }
  if (!currentUserId) {
    alert("User ID tidak ditemukan, refresh halaman");
    return;
  }
  const learningStyle = getCurrentStyle();

  const btn = document.getElementById("generateQuizBtn");
  const originalText = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';

  try {
    const data = await fetchJSON(
      "https://backend-nodejs-production-12a9.up.railway.app/generate-quiz",
      {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          topic,
          numQuestions,
          learningStyle,
          userId: currentUserId,
        }),
      },
    );
    if (data.success && data.questions && data.questions.length > 0) {
      currentQuizQuestions = data.questions;
      displayQuiz(currentQuizQuestions);
      document.getElementById("quizResultArea").style.display = "block";
      alert(
        `✅ Quiz berhasil dibuat! ${data.questions.length} soal tentang "${topic}" siap dikerjakan.`,
      );
    } else {
      alert(
        "❌ Gagal generate quiz: " +
          (data.message || "Tidak ada soal yang dihasilkan"),
      );
    }
  } catch (err) {
    alert("❌ Error: " + err.message);
    console.error(err);
  } finally {
    btn.disabled = false;
    btn.innerHTML = originalText;
  }
}

// ======================== TAMPILKAN QUIZ ========================
function displayQuiz(questionsArray) {
  const container = document.getElementById("quizQuestions");
  if (!container) return;
  container.innerHTML = "";
  questionsArray.forEach((q, idx) => {
    const cleanOptions = q.options.map((opt) => {
      if (typeof opt !== "string") return String(opt);
      return opt.replace(/^[A-D]\.\s*/, "");
    });
    const div = document.createElement("div");
    div.className = "mb-3 border rounded p-2";
    div.innerHTML = `<p><strong>${idx + 1}. ${q.question}</strong></p>`;
    cleanOptions.forEach((opt, optIdx) => {
      const letter = String.fromCharCode(65 + optIdx);
      div.innerHTML += `
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="quiz${idx}" value="${letter}" id="quiz${idx}_${optIdx}">
                    <label class="form-check-label" for="quiz${idx}_${optIdx}">${letter}. ${opt}</label>
                </div>
            `;
    });
    container.appendChild(div);
  });
  document.getElementById("quizFeedback").innerHTML = "";
}

// ======================== SUBMIT JAWABAN QUIZ ========================
async function submitQuiz() {
  if (!currentQuizQuestions || currentQuizQuestions.length === 0) {
    alert("Tidak ada quiz yang sedang dikerjakan");
    return;
  }

  let score = 0;
  let feedback = "";

  for (let i = 0; i < currentQuizQuestions.length; i++) {
    const selected = document.querySelector(`input[name="quiz${i}"]:checked`);
    const userAnswer = selected ? selected.value : null;
    const q = currentQuizQuestions[i];
    const isCorrect = userAnswer === q.correct;
    if (isCorrect) score++;

    let correctAnswerText = q.correct;
    if (q.options && q.correct) {
      const correctIndex = q.correct.charCodeAt(0) - 65;
      if (correctIndex >= 0 && correctIndex < q.options.length) {
        correctAnswerText = q.options[correctIndex];
      }
    }

    feedback += `<div class="mb-2 p-2 ${isCorrect ? "bg-success-subtle" : "bg-danger-subtle"} rounded">
            <strong>Soal ${i + 1}:</strong> ${q.question}<br>
            <strong>Jawaban Anda:</strong> ${userAnswer || "Tidak dijawab"} ${isCorrect ? "✅" : "❌"}<br>
            <strong>Jawaban Benar:</strong> ${q.correct}. ${correctAnswerText}<br>
            <strong>Penjelasan:</strong> ${q.explanation || "Tidak ada penjelasan"}
        </div>`;
  }

  const total = currentQuizQuestions.length;
  const percentage = Math.round((score / total) * 100);
  feedback =
    `<h5>Skor Anda: ${score}/${total} (${percentage}%)</h5>` + feedback;
  document.getElementById("quizFeedback").innerHTML = feedback;

  const topic = document.getElementById("quizTopic")?.value.trim() || "Quiz AI";
  const currentStyle = getCurrentStyle();

  if (currentUserId) {
    fetchJSON(
      "https://backend-nodejs-production-12a9.up.railway.app/update_performance",
      {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          userId: currentUserId,
          activity_id: 999,
          score_performance: percentage,
          old_style: currentStyle,
        }),
      },
    ).catch((err) => console.warn("AI update gagal:", err));

    fetch("save_activity.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        userId: currentUserId,
        activity_id: 999,
        score_performance: percentage,
        style_before: currentStyle,
        summary: `Topik: ${topic} | Skor: ${score}/${total}`,
      }),
    })
      .then((res) => res.json())
      .then((result) => {
        if (result.status === "success")
          console.log("✅ Riwayat quiz tersimpan");
        else console.error("Gagal simpan riwayat:", result.message);
      })
      .catch((err) => console.error("Error simpan PHP:", err));
  }
}

// ======================== INITIALIZATION ========================
document.addEventListener("DOMContentLoaded", async () => {
  generateQuestions();

  try {
    const res = await fetch("get_user_id.php");
    if (!res.ok) throw new Error("Gagal mendapatkan user ID");
    const data = await res.json();
    if (data.userId) {
      currentUserId = data.userId;
      console.log("User ID:", currentUserId);
      const navbarNama = document.getElementById("navbarNama");
      if (navbarNama && data.nama) navbarNama.innerText = data.nama;
    } else {
      console.warn("User ID tidak ditemukan di session");
    }
  } catch (err) {
    console.error("Gagal ambil user ID:", err);
  }

  const analyzeBtn = document.getElementById("analyzeBtn");
  if (analyzeBtn) analyzeBtn.addEventListener("click", analisisGayaBelajar);

  const genQuizBtn = document.getElementById("generateQuizBtn");
  if (genQuizBtn) genQuizBtn.addEventListener("click", generateQuiz);

  const submitQuizBtn = document.getElementById("submitQuizBtn");
  if (submitQuizBtn) submitQuizBtn.addEventListener("click", submitQuiz);

  window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (!navbar) return;
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
  });
});