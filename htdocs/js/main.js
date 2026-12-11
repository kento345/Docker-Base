// 所持アイテムを取得
async function loadItems() {

    try {
        const response = await fetch('api/items.php');


        const text = await response.text();

        console.log('HTTP Status:', response.status);
        console.log('PHP Response:', text);

        const data = JSON.parse(text);

        // 以下は元の処理
        const itemList = document.getElementById('item-list');

        itemList.innerHTML = '';

        if (!data.success) {
            itemList.textContent = data.message;
            return;
        }

        if (data.items.length === 0) {
            itemList.textContent = '所持アイテムはありません。';
            return;
        }

        data.items.forEach(item => {
            const li = document.createElement('li');
            li.textContent = `${item.name} : ${item.quantity}個`;
            itemList.appendChild(li);
        });

    } catch (error) {
        console.error('アイテム取得エラー:', error);
    }
}

// ページ読み込み時に実行
document.addEventListener('DOMContentLoaded', () => {
    loadItems();
});