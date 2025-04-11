## 各種情報

### 本番環境
URL） https://1shinkin-hosho.jp/  
サーバーパス） /home/shinkin-hosho/www/1shinkin-hosho.jp/prod  
ブランチ名） master  

### ステージング環境
URL） https://stg.1shinkin-hosho.jp/  
サーバーパス） /home/shinkin-hosho/www/1shinkin-hosho.jp/stg  
ブランチ名） dev  
ベーシック認証） 1shinkin: hosho

### 管理画面情報
URL） {サイトURL}/admin/  
アカウント: パスワード） 1shinkin: hosho

## サーバーへの反映方法

SSHでサーバーにログインし、該当のディレクトリへ移動し、対応するブランチ（master, dev）からgit pull をして反映します。
デジタルブック（resources/digitalbooks）はデータが重く、外部会社から提供されるデータのためgit管理対象外としFTPでアップロードしています。
フロントエンドのビルドファイル（/public/build）はローカルでビルドします。
git管理対象外のファイルはFTPソフトを使ってアップロードします。

※あくまで現状の反映方法であり今後は他の方法など検討いただいて問題ありません。  

## フロントエンドの開発
ローカルサーバーの起動
```
$ npm run dev
```
アセットファイルのビルド
```
$ npm run build
```


## ステージング環境へ反映する場合
※本番環境の場合もディレクトリ、ブランチが違いますが同様の対応をおこないます。

SSHでサーバーにログインする
```
$ ssh shinkin-hosho@shinkin-hosho.sakura.ne.jp
shinkin-hosho@shinkin-hosho.sakura.ne.jp's password: サーバーパスワードを入力
```

ステージング環境のディレクトリへ移動
```
$ cd /home/shinkin-hosho/www/1shinkin-hosho.jp/stg
```

ステージング環境のルートディレクトリへ移動後devブランチを選択
```
$ git branch
* stg
```
リモートのstgブランチからプル
```
$ git pull
```



## 案件概要
一般には非公開のサイトで、信金保証が全国の信用金庫にユーザーIDとパスワードを発行し、閲覧できるようになるサイトです。


## 仕様
ログインするとすべてのページでURLに?bankCode={金融コード}が付与されます。
ユーザIDとパスワードは初期構築時にルールに基づいて一括で発行し必要があればパスワードを確認・変更することが出来るようになっています。



## その他
