const forgeArea = document.getElementById('forgeArea');
const startFusion = document.getElementById('startFusion');

/**
 * Crée visuellement les items
 */
function createItems(rang, quantity) {
    for (let i = 0; i < quantity; i++) {
        const div = document.createElement('div');
        div.classList.add('item');
        div.textContent = `R${rang}`;
        div.dataset.rang = rang;
        forgeArea.appendChild(div);
    }
}

/**
 * Fusion d’un rang
 */
async function fusionner(rang) {
    return new Promise(resolve => {
        const items = [...document.querySelectorAll(`.item[data-rang="${rang}"]`)];
        if (items.length < rang) return resolve(false);

        const toFuse = items.slice(0, rang);
        toFuse.forEach(el => el.classList.add('fusing'));

        setTimeout(() => {
            toFuse.forEach(el => el.remove());
            const newEl = document.createElement('div');
            newEl.classList.add('item', 'new-rank');
            newEl.textContent = `R${rang + 1}`;
            newEl.dataset.rang = rang + 1;
            forgeArea.appendChild(newEl);
            resolve(true);
        }, 1500);
    });
}

/**
 * Lancement de la fusion animée
 */
startFusion.addEventListener('click', async () => {
    forgeArea.innerHTML = '';

    const r2 = parseInt(document.querySelector('input[name="rang2"]').value) || 0;
    const r3 = parseInt(document.querySelector('input[name="rang3"]').value) || 0;
    const r4 = parseInt(document.querySelector('input[name="rang4"]').value) || 0;
    const r5 = parseInt(document.querySelector('input[name="rang5"]').value) || 0;

    createItems(2, r2);
    createItems(3, r3);
    createItems(4, r4);
    createItems(5, r5);

    for (let rang = 2; rang < 6; rang++) {
        let possible = true;
        while (possible) {
            possible = await fusionner(rang);
            await new Promise(r => setTimeout(r, 800));
        }
    }
});
