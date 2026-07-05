// -------------------------------------------------------------
// [STATE & DATA] สเตทคงอยู่ของแอปพลิเคชันและการดึงข้อมูลด่าน
// -------------------------------------------------------------
let levelData = []; // ข้อมูลด่านที่จะถูกโหลดมาจากฐานข้อมูล SQLite

let gameState = {
    currentLevelIdx: 0,
    score: 0,
    userAnswers: [], 
    selectedSlotIdx: null 
};

// ฟังก์ชันดึงข้อมูลด่านผ่าน API (PHP หลังบ้าน)
async function fetchLevelsFromDatabase() {
    try {
        const response = await fetch('api.php');
        if (!response.ok) throw new Error('การตอบกลับจากเครือข่ายไม่สมบูรณ์');
        levelData = await response.json();
        console.log('โหลดข้อมูลด่านจาก SQLite สำเร็จ:', levelData);
    } catch (error) {
        console.error('ไม่สามารถโหลดข้อมูลด่านได้:', error);
        alert('เกิดข้อผิดพลาด: ไม่สามารถดึงข้อมูลโจทย์จากฐานข้อมูลได้');
    }
}

// -------------------------------------------------------------
// [LOGIC] ตรรกะระบบการทำงานและการควบคุมหน้าจอ (App Navigation)
// -------------------------------------------------------------
function switchScreen(screenId) {
    const screens = ['screen-home', 'screen-lesson', 'screen-game', 'screen-end'];
    screens.forEach(id => {
        document.getElementById(id).classList.add('hidden');
    });
    document.getElementById(screenId).classList.remove('hidden');
}

function switchTab(tabNum) {
    for(let i=1; i<=5; i++) {
        document.getElementById(`tab-content-${i}`).classList.add('hidden');
        document.getElementById(`tab-btn-${i}`).classList.remove('bg-yellow-200');
        document.getElementById(`tab-btn-${i}`).classList.add('bg-white');
    }
    document.getElementById(`tab-content-${tabNum}`).classList.remove('hidden');
    document.getElementById(`tab-btn-${tabNum}`).classList.add('bg-yellow-200');
}

// ตั้งค่าเริ่มต้นของแท็บบทเรียน
switchTab(1);

// เริ่มเกม (จะโหลดข้อมูลสดใหม่จาก SQLite ทุกครั้งที่เริ่มเล่นใหม่)
async function startGame() {
    await fetchLevelsFromDatabase();
    
    if (levelData.length === 0) {
        alert('ไม่พบข้อมูลด่านในฐานข้อมูล SQLite หรือระบุตำแหน่งไฟล์ไม่ถูกต้อง');
        return;
    }

    gameState.currentLevelIdx = 0;
    gameState.score = 0;
    switchScreen('screen-game');
    loadLevel(gameState.currentLevelIdx);
}

function quitGame() {
    switchScreen('screen-home');
}

function resetGame() {
    document.getElementById('student-name-input').value = "";
    document.getElementById('cert-name-display').innerText = "......................................................";
    switchScreen('screen-home');
}

// -------------------------------------------------------------
// [LOGIC] ตรรกะการคุมเกมเพลย์และการเรนเดอร์ช่องปริศนา
// -------------------------------------------------------------
function loadLevel(levelIdx) {
    const level = levelData[levelIdx];
    
    document.getElementById('hud-level').innerText = level.id;
    document.getElementById('hud-score').innerText = gameState.score;
    document.getElementById('game-category').innerText = level.category;

    gameState.userAnswers = new Array(level.answers.length).fill(null);
    
    renderPuzzle(level);
    validateFormCompletion();
}

function renderPuzzle(level) {
    let htmlText = level.text;
    
    for (let i = 0; i < level.answers.length; i++) {
        const valueDisplay = gameState.userAnswers[i] !== null ? gameState.userAnswers[i] : "?";
        const slotClass = gameState.userAnswers[i] !== null ? "slot-blank slot-filled text-xl text-black font-extrabold" : "slot-blank text-gray-500";
        
        const slotButtonHtml = `<button onclick="openChoicesModal(${i})" class="${slotClass}">${valueDisplay}</button>`;
        htmlText = htmlText.replace(`{${i}}`, slotButtonHtml);
    }
    
    document.getElementById('puzzle-container').innerHTML = htmlText;
}

function shuffleArray(array) {
    let shuffled = [...array];
    for (let i = shuffled.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }
    return shuffled;
}

function openChoicesModal(slotIdx) {
    gameState.selectedSlotIdx = slotIdx;
    const level = levelData[gameState.currentLevelIdx];
    const originalChoices = level.choices[slotIdx];
    
    const randomizedChoices = shuffleArray(originalChoices);
    const gridContainer = document.getElementById('choices-grid');
    gridContainer.innerHTML = ""; 

    randomizedChoices.forEach(choice => {
        const btn = document.createElement('button');
        btn.className = "blocky-btn bg-amber-100 hover:bg-amber-200 py-3 text-lg font-bold text-center";
        btn.innerText = choice;
        btn.onclick = () => selectChoice(choice);
        gridContainer.appendChild(btn);
    });

    document.getElementById('modal-choices').classList.remove('hidden');
}

function closeChoicesModal() {
    document.getElementById('modal-choices').classList.add('hidden');
}

function selectChoice(value) {
    const slotIdx = gameState.selectedSlotIdx;
    gameState.userAnswers[slotIdx] = value;
    
    closeChoicesModal();
    renderPuzzle(levelData[gameState.currentLevelIdx]);
    validateFormCompletion();
}

function validateFormCompletion() {
    const allFilled = gameState.userAnswers.every(ans => ans !== null);
    const submitBtn = document.getElementById('btn-submit-answer');
    
    if (allFilled) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    } else {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
    }
}

// -------------------------------------------------------------
// [LOGIC] ระบบตรวจคำตอบและแสดง Feedback หน้าต่างแจ้งเตือนสไตล์บล็อก
// -------------------------------------------------------------
function checkAnswer() {
    const level = levelData[gameState.currentLevelIdx];
    let totalCorrect = true;
    let wrongSlotsCount = 0;

    for (let i = 0; i < level.answers.length; i++) {
        // ใช้ != เพื่อข้ามการเช็กความเข้มงวดของ Type ระหว่าง String และ Number ของฐานข้อมูล
        if (gameState.userAnswers[i] != level.answers[i]) { 
            totalCorrect = false;
            wrongSlotsCount++;
            gameState.userAnswers[i] = null; // ล้างคำตอบเฉพาะช่องที่ตอบผิดให้ผู้เล่นแก้ใหม่
        }
    }

    if (totalCorrect) {
        gameState.score += 100;
        showFeedbackModal(
            true, 
            "🎉 ถูกต้องยอดเยี่ยม!", 
            `คุณไขปริศนาโครงสร้างตรรกะข้อนี้ได้อย่างถูกต้อง รับคะแนนโบนัสสะสม +100 คะแนน`
        );
    } else {
        showFeedbackModal(
            false, 
            "❌ ยังไม่ถูกต้องนะ!", 
            `มีช่องที่คำนวณผิดพลาดไปทั้งหมด ${wrongSlotsCount} ตำแหน่ง ลองวิเคราะห์ดูใหม่อีกครั้งนะ`
        );
        renderPuzzle(level);
        validateFormCompletion();
    }
}

function showFeedbackModal(isSuccess, title, msg) {
    const card = document.getElementById('feedback-card');
    const titleEl = document.getElementById('feedback-title');
    const msgEl = document.getElementById('feedback-message');
    const actionBtn = document.getElementById('feedback-action-btn');

    titleEl.innerText = title;
    msgEl.innerText = msg;

    if (isSuccess) {
        card.className = "blocky-box w-full max-w-md p-6 text-center bg-[#bbf7d0]"; 
        actionBtn.className = "blocky-btn bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2 px-8 text-lg w-full";
        
        if (gameState.currentLevelIdx >= levelData.length - 1) {
            actionBtn.innerText = "🏁 สิ้นสุดภารกิจและรับเกียรติบัตร";
            actionBtn.onclick = () => {
                closeFeedbackModal();
                showEndScreen();
            };
        } else {
            actionBtn.innerText = "➡️ ลุยด่านถัดไป";
            actionBtn.onclick = () => {
                closeFeedbackModal();
                goToNextLevel();
            };
        }
    } else {
        card.className = "blocky-box w-full max-w-md p-6 text-center bg-[#fecdd3]"; 
        actionBtn.className = "blocky-btn bg-rose-500 hover:bg-rose-600 text-white font-bold py-2 px-8 text-lg w-full";
        actionBtn.innerText = "🔄 ลองใหม่อีกครั้ง";
        actionBtn.onclick = closeFeedbackModal;
    }

    document.getElementById('modal-feedback').classList.remove('hidden');
}

function closeFeedbackModal() {
    document.getElementById('modal-feedback').classList.add('hidden');
}

function goToNextLevel() {
    gameState.currentLevelIdx++;
    loadLevel(gameState.currentLevelIdx);
}

// -------------------------------------------------------------
// [LOGIC] ระบบออกเกียรติบัตรและการปริ้นท์งานหลังเรียนจบ
// -------------------------------------------------------------
function showEndScreen() {
    switchScreen('screen-end');
    document.getElementById('end-score').innerText = gameState.score;
    
    const today = new Date();
    const dateStr = today.getDate() + '/' + (today.getMonth()+1) + '/' + (today.getFullYear());
    document.getElementById('cert-date').innerText = dateStr;
}

function updateCertificateName() {
    const inputVal = document.getElementById('student-name-input').value.trim();
    const displayEl = document.getElementById('cert-name-display');
    if (inputVal !== "") {
        displayEl.innerText = inputVal;
    } else {
        displayEl.innerText = "......................................................";
    }
}