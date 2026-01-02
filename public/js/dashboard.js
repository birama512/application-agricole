const var1 = document.getElementById('diag1');
const var2 = document.getElementById('diag2');
const var3 = document.getElementById('diag3');
const var4 = document.getElementById('diag4');

new Chart(var1, {
    type: 'bar',
    data: {
      labels: obj.noms_produits,
      datasets: [{
        label: 'Stock disponible par produit',
        data: obj.stocks,
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });


new Chart(var2, {
    type: 'bar',
    data: {
      labels: obj.noms_mois,
      datasets: [{
        label: 'Recolte par mois en KG',
        data: obj.quantites,
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  new Chart(var3, {
    type: 'line',
    data: {
      labels: obj.noms_ms,
      datasets: [{
        label: 'Ventes par mois en FCFA',
        data: obj.montants,
        tension: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

  new Chart(var4, {
    type: 'doughnut',
    data: {
      labels: obj.noms,
      datasets: [{
        label: 'Pertes par moix en FCFA',
        data: obj.pertes,
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });

