function titreValide(titre) {
  // Vérifie que la variable existe, est une chaîne et n'est pas vide après trim
  return typeof titre === "string" && titre.trim().length > 0;
}

let tasks = [
  { text: "Apprendre JavaScript", done: false },
  { text: "Faire les courses", done: true },
  { text: "Aller courir", done: false },
];

// ----------------------
// Fonction d'affichage
// ----------------------
function renderTasks(filter = "all") {
  const list = document.getElementById("taskList");
  list.innerHTML = ""; // Nettoyer la liste
}

// Filtrage selon le choix
const filteredTasks = tasks.filter((task) => {
  if (filter === "todo") return !task.done;
  if (filter === "done") return task.done;
  return true; // "all"
});
