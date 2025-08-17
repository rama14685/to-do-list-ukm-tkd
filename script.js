document.addEventListener("DOMContentLoaded", () => {
  // --- ELEMEN UTAMA & MODAL ---
  const activityList = document.getElementById("activity-list");
  const activityListTitle = document.getElementById("activity-list-title");
  const showAllBtn = document.getElementById("show-all-btn");
  const recapBtn = document.getElementById("recap-btn");
  const recapModal = document.getElementById("recap-modal");
  const recapList = document.getElementById("recap-list");

  // Modal Tambah Kegiatan
  const addActivityModal = document.getElementById("add-activity-modal");
  const addActivityModalBtn = document.getElementById("add-activity-modal-btn");
  const activityForm = document.getElementById("activity-form");
  const activityTitleInput = document.getElementById("activity-title-input");
  const activityDateInput = document.getElementById("activity-date-input");
  const activityTimeInput = document.getElementById("activity-time-input");

  // Modal Sub-Tugas
  const subTaskModal = document.getElementById("sub-task-modal");
  const modalActivityTitle = document.getElementById("modal-activity-title");
  const subTaskForm = document.getElementById("sub-task-form");
  const subTaskInput = document.getElementById("sub-task-input");
  const subTaskList = document.getElementById("sub-task-list");

  // --- ELEMEN KALENDER ---
  const monthYearHeader = document.getElementById("month-year-header");
  const calendarGrid = document.getElementById("calendar-grid");
  const prevMonthBtn = document.getElementById("prev-month-btn");
  const nextMonthBtn = document.getElementById("next-month-btn");

  // --- STATE MANAGEMENT ---
  let currentActivityId = null;
  let allActivities = [];
  let currentDate = new Date();
  let selectedDate = null;

  function getLocalDateString(date) {
    const yyyy = date.getFullYear();
    const mm = String(date.getMonth() + 1).padStart(2, "0");
    const dd = String(date.getDate()).padStart(2, "0");
    return `${yyyy}-${mm}-${dd}`;
  }

  function generateCalendar(year, month) {
    calendarGrid.innerHTML = "";
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const monthName = new Date(year, month).toLocaleDateString("id-ID", {
      month: "long",
      year: "numeric",
    });
    monthYearHeader.textContent = monthName;
    const firstDayOfMonth = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    for (let i = 0; i < firstDayOfMonth; i++) {
      const emptyCell = document.createElement("div");
      emptyCell.className = "day other-month";
      calendarGrid.appendChild(emptyCell);
    }

    for (let i = 1; i <= daysInMonth; i++) {
      const dayCell = document.createElement("div");
      dayCell.className = "day";
      dayCell.textContent = i;
      const cellDate = new Date(year, month, i);
      cellDate.setHours(0, 0, 0, 0);

      if (cellDate < today) dayCell.classList.add("past-day");
      if (cellDate.getTime() === today.getTime())
        dayCell.classList.add("today");

      const dateString = getLocalDateString(cellDate);

      if (allActivities.some((act) => act.due_date.startsWith(dateString))) {
        dayCell.classList.add("has-activity");
      }

      if (selectedDate && cellDate.getTime() === selectedDate.getTime()) {
        dayCell.classList.add("selected");
      }

      if (!dayCell.classList.contains("past-day")) {
        dayCell.addEventListener("click", () => {
          const newSelectedDate = new Date(year, month, i);
          newSelectedDate.setHours(0, 0, 0, 0);

          if (
            selectedDate &&
            selectedDate.getTime() === newSelectedDate.getTime()
          ) {
            selectedDate = null;
          } else {
            selectedDate = newSelectedDate;
          }
          filterActivitiesByDate();
          generateCalendar(year, month);
        });
      }
      calendarGrid.appendChild(dayCell);
    }
  }

  async function loadActivities() {
    const response = await fetch("api/ambil_kegiatan.php");
    allActivities = await response.json();
    filterActivitiesByDate();
    generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
  }

  function filterActivitiesByDate() {
    let activitiesToDisplay = allActivities;
    const listTitleHeader = document.querySelector(
      ".activity-section-header h3"
    );

    if (selectedDate) {
      const dateString = getLocalDateString(selectedDate);
      activitiesToDisplay = allActivities.filter((act) =>
        act.due_date.startsWith(dateString)
      );
      listTitleHeader.textContent = `Kegiatan pada ${selectedDate.toLocaleDateString(
        "id-ID",
        { weekday: "long", day: "numeric", month: "long" }
      )}`;
      showAllBtn.style.display = "inline-block";
    } else {
      listTitleHeader.textContent = "Semua Kegiatan";
      showAllBtn.style.display = "none";
    }

    activityList.innerHTML = "";
    activitiesToDisplay.forEach((activity, index) => {
      displayActivity(activity, index);
    });
  }

  function displayActivity(activity, index) {
    const li = document.createElement("li");
    li.className = "activity-item";
    li.dataset.id = activity.id;
    li.style.animationDelay = `${index * 0.1}s`;
    const progress =
      activity.total_subtasks > 0
        ? (activity.completed_subtasks / activity.total_subtasks) * 100
        : 0;
    const date = new Date(activity.due_date);
    const formattedDate = date.toLocaleDateString("id-ID", {
      day: "numeric",
      month: "long",
    });
    const formattedTime = date.toLocaleTimeString("id-ID", {
      hour: "2-digit",
      minute: "2-digit",
    });

    li.innerHTML = `<div class="activity-header"><div><h3>${activity.activity_title}</h3><div class="activity-datetime">${formattedDate} - ${formattedTime} WIB</div></div><button class="delete-activity-btn" data-id="${activity.id}">&times;</button></div><div class="progress-bar-container"><div class="progress-bar" style="width: ${progress}%"></div></div>`;
    li.addEventListener("click", (e) => {
      if (!e.target.classList.contains("delete-activity-btn"))
        openModal(subTaskModal, activity.id, activity.activity_title);
    });
    activityList.appendChild(li);
  }

  async function addActivity(e) {
    e.preventDefault();
    const title = activityTitleInput.value.trim();
    const date = activityDateInput.value;
    const time = activityTimeInput.value;
    if (!title || !date || !time) return;
    const due_date = `${date} ${time}`;
    await fetch("api/tambah_kegiatan.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ activity_title: title, due_date: due_date }),
    });
    activityForm.reset();
    closeModal(addActivityModal);
    loadActivities();
  }

  async function deleteActivity(id) {
    if (!confirm("Apakah Anda yakin ingin menghapus kegiatan ini?")) return;
    await fetch("api/hapus_kegiatan.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id: id }),
    });
    loadActivities();
  }

  function openModal(modalElement, activityId = null, activityTitle = "") {
    if (activityId) {
      currentActivityId = activityId;
      modalActivityTitle.textContent = activityTitle;
      loadSubTasks(activityId);
    }
    modalElement.style.display = "flex";
  }

  function closeModal(modalElement) {
    modalElement.style.display = "none";
    if (modalElement.id === "sub-task-modal") loadActivities();
  }

  async function loadSubTasks(activityId) {
    const response = await fetch(
      `api/ambil_subtask.php?activity_id=${activityId}`
    );
    const subTasks = await response.json();
    subTaskList.innerHTML = "";
    subTasks.forEach((st) => displaySubTask(st));
  }

  function displaySubTask(subTask) {
    const li = document.createElement("li");
    li.className = `sub-task-item ${subTask.is_completed ? "completed" : ""}`;
    li.dataset.id = subTask.id;
    li.innerHTML = `<input type="checkbox" ${
      subTask.is_completed ? "checked" : ""
    }><label>${
      subTask.sub_task_text
    }</label><button class="delete-subtask-btn">&times;</button>`;
    li.querySelector('input[type="checkbox"]').addEventListener("change", (e) =>
      updateSubTaskStatus(subTask.id, e.target.checked)
    );
    li.querySelector(".delete-subtask-btn").addEventListener("click", () =>
      deleteSubTask(subTask.id)
    );
    subTaskList.appendChild(li);
  }

  async function addSubTask(e) {
    e.preventDefault();
    const text = subTaskInput.value.trim();
    if (!text || !currentActivityId) return;
    await fetch("api/tambah_subtask.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        activity_id: currentActivityId,
        sub_task_text: text,
      }),
    });
    subTaskInput.value = "";
    loadSubTasks(currentActivityId);
  }

  async function updateSubTaskStatus(id, isCompleted) {
    const response = await fetch("api/update_subtask.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id: id, is_completed: isCompleted }),
    });
    const result = await response.json();
    if (result.activity_completed) {
      closeModal(subTaskModal);
    } else {
      loadSubTasks(currentActivityId);
    }
  }

  async function deleteSubTask(id) {
    await fetch("api/hapus_subtask.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ id: id }),
    });
    loadSubTasks(currentActivityId);
  }

  async function loadRecapData() {
    recapList.innerHTML = "<li>Memuat data...</li>";
    const response = await fetch("api/rekap_kegiatan.php");
    const recapData = await response.json();
    recapList.innerHTML = "";
    if (recapData.length === 0) {
      recapList.innerHTML = "<li>Belum ada kegiatan yang selesai.</li>";
      return;
    }
    recapData.forEach((item) => {
      const li = document.createElement("li");
      li.className = "recap-item";
      const date = new Date(item.due_date);
      const formattedDate = date.toLocaleDateString("id-ID", {
        weekday: "long",
        day: "numeric",
        month: "long",
        year: "numeric",
      });
      li.innerHTML = `<h4>${item.activity_title}</h4><p>Diselesaikan pada: ${formattedDate}</p>`;
      recapList.appendChild(li);
    });
  }

  prevMonthBtn.addEventListener("click", () => {
    currentDate.setMonth(currentDate.getMonth() - 1);
    generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
  });
  nextMonthBtn.addEventListener("click", () => {
    currentDate.setMonth(currentDate.getMonth() + 1);
    generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
  });
  showAllBtn.addEventListener("click", () => {
    selectedDate = null;
    filterActivitiesByDate();
    generateCalendar(currentDate.getFullYear(), currentDate.getMonth());
  });
  addActivityModalBtn.addEventListener("click", () =>
    openModal(addActivityModal)
  );
  recapBtn.addEventListener("click", () => {
    openModal(recapModal);
    loadRecapData();
  });

  document.querySelectorAll(".close-btn").forEach((btn) => {
    const modalElement = document.getElementById(btn.dataset.target);
    btn.addEventListener("click", () => closeModal(modalElement));
  });
  document.querySelectorAll(".modal-overlay").forEach((mo) => {
    mo.addEventListener("click", (e) => {
      if (e.target === mo) closeModal(mo);
    });
  });

  activityForm.addEventListener("submit", addActivity);
  subTaskForm.addEventListener("submit", addSubTask);
  activityList.addEventListener("click", (e) => {
    if (e.target.classList.contains("delete-activity-btn")) {
      const id = e.target.dataset.id;
      deleteActivity(id);
    }
  });

  loadActivities();
});
