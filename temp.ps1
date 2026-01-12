=Start-Process php -ArgumentList 'artisan','serve','--host=127.0.0.1','--port=8000' -PassThru
Start-Sleep 3
=Invoke-RestMethod -Headers @{Accept='application/json'} -Uri 'http://127.0.0.1:8000/api/categories/beverage/products'
 | ConvertTo-Json -Depth 5 | Out-Host
Stop-Process -Id .Id
