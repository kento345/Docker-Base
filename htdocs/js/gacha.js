const gachaButton = document.getElementById('gacha-button');
const gachaResult = document.getElementById('gacha-result');

// CSRFトークンを取得
const csrfToken = document.querySelector(
    'meta[name="csrf-token"]'
).content;

// ガチャ実行
gachaButton.addEventListener('click', async () => {

    gachaButton.disabled = true;

    gachaResult.textContent = '抽選中...';

    try {

        const response = await fetch('api/gacha.php', {
            method: 'POST',

            headers: {
                'X-CSRF-Token': csrfToken
            }
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message);
        }

        // 抽選結果を表示
        gachaResult.textContent = data.message;

        // 所持アイテムを再取得
        await loadItems();

    } catch (error) {

        gachaResult.textContent =
            error.message || '通信に失敗しました。';

    } finally {

        gachaButton.disabled = false;
    }
});