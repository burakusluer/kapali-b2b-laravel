
# Test Planlama

> abi bu testler önemli yani atlama lütfen her senaryo yu test edip bana şu şöyle olsun yada şurda hata var diye bildir
> test environment da bırakıyorum laravel i sebebi hatalar sanada çıksın ki beni doğru bilgilendir

## Users

> Eposta adreslerini kullanarak login olabilirsin abi ama ilk kullanıcı admin herkezin şifresi test ortamı olduğun 
> için aynı **_'password'_** company_id si null olan user Omer Varlık System Admin

```json
[
    {
        "id": 1,
        "name": "Omer Varlık",
        "email": "admin@kiymetag.test",
        "email_verified_at": "2026-09-06 06:50:21",
        "password": "$2y$12$wanQUworsQ9fKRMMkwkbSebdtN2JlV.i5Z6v1lDzCj9XWK8Ha100O",
        "remember_token": "jMBPwCzcaM",
        "created_at": "2026-09-06 06:50:22",
        "updated_at": "2026-09-06 06:50:22",
        "company_id": null
    },
    {
        "id": 2,
        "name": "Orville Kuhn",
        "email": "kub.kiley@example.com",
        "email_verified_at": "2026-09-06 06:50:22",
        "password": "$2y$12$F9q7Zc2.Zt4yqek4.yqit..YpneJc5PsNBEvm.MvpLn8U47nI/Wky",
        "remember_token": "4XdlHrj2Pw",
        "created_at": "2026-09-06 06:50:22",
        "updated_at": "2026-09-06 06:50:22",
        "company_id": 1
    },
    {
        "id": 3,
        "name": "Alize Corwin",
        "email": "nnader@example.net",
        "email_verified_at": "2026-09-06 06:50:22",
        "password": "$2y$12$F9q7Zc2.Zt4yqek4.yqit..YpneJc5PsNBEvm.MvpLn8U47nI/Wky",
        "remember_token": "AkpYLjYx7U",
        "created_at": "2026-09-06 06:50:22",
        "updated_at": "2026-09-06 06:50:22",
        "company_id": 2
    },
    {
        "id": 4,
        "name": "Carmel Marks",
        "email": "dolores.abbott@example.net",
        "email_verified_at": "2026-09-06 06:50:22",
        "password": "$2y$12$F9q7Zc2.Zt4yqek4.yqit..YpneJc5PsNBEvm.MvpLn8U47nI/Wky",
        "remember_token": "JetPpBLtdc",
        "created_at": "2026-09-06 06:50:22",
        "updated_at": "2026-09-06 06:50:22",
        "company_id": 3
    },
    {
        "id": 5,
        "name": "Joesph Boyer",
        "email": "fgreen@example.net",
        "email_verified_at": "2026-09-06 06:50:22",
        "password": "$2y$12$F9q7Zc2.Zt4yqek4.yqit..YpneJc5PsNBEvm.MvpLn8U47nI/Wky",
        "remember_token": "EnMPzMTkyL",
        "created_at": "2026-09-06 06:50:22",
        "updated_at": "2026-09-06 06:50:22",
        "company_id": 4
    },
    {
        "id": 6,
        "name": "Leland Larson",
        "email": "junius.brakus@example.org",
        "email_verified_at": "2026-09-06 06:50:22",
        "password": "$2y$12$F9q7Zc2.Zt4yqek4.yqit..YpneJc5PsNBEvm.MvpLn8U47nI/Wky",
        "remember_token": "TzzViU5xJ29kzbYxA6NOooz0YdIyecUT5GLdpmBTmlfIa1doTGvUE1VPTNsB",
        "created_at": "2026-09-06 06:50:22",
        "updated_at": "2026-09-06 06:50:22",
        "company_id": 5
    },
    {
        "id": 7,
        "name": "Miss Hermina Fadel Jr.",
        "email": "rutherford.lexie@example.net",
        "email_verified_at": "2026-09-06 06:50:22",
        "password": "$2y$12$F9q7Zc2.Zt4yqek4.yqit..YpneJc5PsNBEvm.MvpLn8U47nI/Wky",
        "remember_token": "6puROXqM4y",
        "created_at": "2026-09-06 06:50:22",
        "updated_at": "2026-09-06 06:50:22",
        "company_id": 6
    }
]

```


## Register

[Bu adresten yeni user/company oluştur(bizde herkiside aynı anda oluşturulmak zorunda)](https://gold.mdijital.io/login)

> hemen arkasından seni evrakları yükleyebileceğin bir ekrana yönlendirmesi gerekiyor ben test ettim fakat bende 
> bazı şeyleri atlayabilirim
