// Random recipe functionality for admin panel
const refreshButton = document.querySelector("#refresh-recipes");
const recipeCards = document.querySelector(".recipe-cards");

// Array of random cuisine types to mix things up
const cuisineTypes = ['french', 'european', 'mediterranean', ''];
const queries = ['', 'chicken', 'beef', 'vegetarian', 'soup', 'pasta', 'fish'];

function loadRandomRecipes() {
  // Pick random cuisine and query for variety
  const randomCuisine = cuisineTypes[Math.floor(Math.random() * cuisineTypes.length)];
  const randomQuery = queries[Math.floor(Math.random() * queries.length)];
  
  // Show loading
  recipeCards.innerHTML = '<p>🎲 Chargement de nouvelles recettes...</p>';
  
  // Build URL with random parameters
  const params = new URLSearchParams({
    query: randomQuery,
    number: 6, // More recipes for better variety
    cuisine: randomCuisine,
    sort: 'random' // Request random sorting
  });
  
  fetch(`../functions/recipe-proxy.php?${params}`)
    .then(response => response.json())
    .then(data => {
      if (data.error) {
        recipeCards.innerHTML = `<p style="color: red;">❌ ${data.error}</p>`;
        return;
      }
      
      displayRecipes(data.results || []);
    })
    .catch(error => {
      console.error('Recipe fetch error:', error);
      recipeCards.innerHTML = '<p style="color: red;">❌ Erreur lors de la récupération des recettes</p>';
    });
}

function displayRecipes(recipes) {
  recipeCards.innerHTML = '';
  
  if (recipes.length === 0) {
    recipeCards.innerHTML = '<p>Aucune recette trouvée. Essayez une autre recherche.</p>';
    return;
  }
  
  recipes.forEach(recipe => {
    const card = document.createElement('div');
    card.className = 'recipe-card';
    
    // Clean up the summary (remove HTML tags)
    const cleanSummary = recipe.summary ? 
      recipe.summary.replace(/<[^>]*>/g, '').substring(0, 150) + '...' : 
      'Pas de description disponible';
    
    card.innerHTML = `
      <div class="recipe-image">
        <img src="${recipe.image}" alt="${recipe.title}" loading="lazy">
      </div>
      <div class="recipe-info">
        <h3>${recipe.title}</h3>
        <p class="recipe-summary">${cleanSummary}</p>
        <div class="recipe-meta">
          <span class="recipe-time">⏱️ ${recipe.readyInMinutes || '?'} min</span>
          <span class="recipe-servings">👥 ${recipe.servings || '?'} pers</span>
          ${recipe.vegan ? '<span class="recipe-tag">🌱 Vegan</span>' : ''}
          ${recipe.vegetarian ? '<span class="recipe-tag">🥬 Végétarien</span>' : ''}
        </div>
        <div class="recipe-actions">
          <a href="${recipe.sourceUrl}" target="_blank" class="cta">Voir la recette complète</a>
        </div>
      </div>
    `;
    
    recipeCards.appendChild(card);
  });
}


// Event listeners
refreshButton.addEventListener('click', loadRandomRecipes);

// Load initial random recipes when page loads
window.addEventListener('DOMContentLoaded', () => {
  // Small delay to ensure other scripts are loaded
  setTimeout(loadRandomRecipes, 500);
});