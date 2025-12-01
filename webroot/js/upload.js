$(function() {
    var today = new Date();

    $('#upload-csv').click(function() {
        if (confirm('データをアップロードしますか？')) {
            $.ajax({
                url: BASE_URL + 'data/send-csv',
                type: 'POST',
                data: {
                    date: today.getFullYear() + '-' + (today.getMonth() + 1) + '-' + today.getDate()
                },
                dataType: 'json'
            })
              .done(function(data) {
                  if (data.result) {
                      alert('送信完了しました')
                  }
              })
              .fail(function() {
                  alert('失敗しました')
              })
        }
    })
})