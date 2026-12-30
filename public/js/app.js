// Confirmation de suppression
document.addEventListener("submit", (e) => {
  const msg = e.target.dataset.confirm;
  if (msg && !confirm(msg)) e.preventDefault();
  if (
    e.target.classList.contains("suppression") &&
    !confirm("Confirmer la suppression ?")
  ) {
    e.preventDefault();
  }
});

// Recherche instantanée dans les tableaux
document.getElementById("recherche")?.addEventListener("input", (e) => {
  const mot = e.target.value.toLowerCase();
  document.querySelectorAll("tbody tr").forEach((tr) => {
    tr.hidden = !tr.textContent.toLowerCase().includes(mot);
  });
});

// Vérification : heure de fin après heure de début
document.querySelectorAll('input[name="heure_fin"]').forEach((fin) => {
  const form = fin.closest("form");
  const debut = form?.querySelector('input[name="heure_debut"]');
  if (!debut) return;
  form.addEventListener("input", () => {
    fin.setCustomValidity(
      fin.value && debut.value && fin.value <= debut.value
        ? "L'heure de fin doit être après l'heure de début."
        : "",
    );
  });
});
