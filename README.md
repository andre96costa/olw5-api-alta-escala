# OLW5 - Api de Aulta Escala

## Desenvolvimento da API
Começamos criando os models, migrations, seeders, factories e controllers com o comando `php artisan make:model ModelName -m -s -f --api`. Após, criamos os relacionamentos entre os models.
Nas factories, criamos o padrão de dados que precisamos para popular o banco com dados fake e utilizamos as seeds para popular o banco. Com atenção especial a **ProductSeeder** que utiliza de uma tecnica para criar dados relacionados ao mesmo tempo.

Para a parte de cadastro de usuário utilizamos a biblioteca **laravel/breeze --dev**. Esta lib trás configurações prontas de autenticação de usuario, criação de usuario. Foram feitas pequenas modificações para que a biblioteca funcionace exclusivamente para API. Em especial nas classes **AuthenticatedSessionController.php** e **RegisteredUserController.php** e no arquivo **auth.php**.

Configuramos o filesystem para ser utilizado o minio, instalando o driver da amazon **composer require league/flysystem-aws-s3-v3 "^3.0" --with-all-dependencies**, desta forma podendo salvar dados em um bucket.

Utilizamos o recurso de **Policy** para criar regras especificas de acesso aos recursos do sistema.
Também foi utilizado **Requests** para validar e autorizar o acesso.
Foi utilizado o recurso de **observer** para um dos models do sistema.
