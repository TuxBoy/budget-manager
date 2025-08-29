
const newItem = (event) => {
    const collectionHolder = document.querySelector(event.currentTarget.dataset.collection);

    const item = document.createElement('div');

    item.classList.add('input-group');
    item.innerHTML = collectionHolder
        .dataset
        .prototype
        .replace(/__name__/g, collectionHolder.dataset.index)
    ;

    item.querySelector('.btn-remove').addEventListener('click', (event) => item.remove())

    collectionHolder.appendChild(item);

    collectionHolder.dataset.index++;
}

document
    .querySelectorAll('.btn-remove')
    .forEach(btn => btn.addEventListener("click", (e) => e.currentTarget.closest(".col-4").remove()));

document
.querySelectorAll('.btn-add')
    .forEach(element => element.addEventListener('click', newItem));
