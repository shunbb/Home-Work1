@extends('app')

@section('title', 'Confirm')

@section('content')
<div style="max-width: 600px; margin: 0 auto; padding: 50px 0;">
    <h2 style="text-align: center; color: #8b7969; margin-bottom: 40px;">Confirm</h2>
    
    <form action="/contact/thanks" method="POST">
        @csrf
        <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
            <tr>
                <th style="text-align: left; padding: 15px; border-bottom: 1px solid #eee; width: 40%;">お名前</th>
                <td style="padding: 15px; border-bottom: 1px solid #eee;">
                    {{ $contact['first_name'] ?? '' }} {{ $contact['last_name'] ?? '' }}
                </td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 15px; border-bottom: 1px solid #eee;">性別</th>
                <td style="padding: 15px; border-bottom: 1px solid #eee;">
                    @php
                        $gender = $contact['gender'] ?? '1';
                        echo ($gender == '1') ? '男性' : (($gender == '2') ? '女性' : 'その他');
                    @endphp
                </td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 15px; border-bottom: 1px solid #eee;">メールアドレス</th>
                <td style="padding: 15px; border-bottom: 1px solid #eee;">
                    {{ $contact['email'] ?? '' }}
                </td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 15px; border-bottom: 1px solid #eee;">電話番号</th>
                <td style="padding: 15px; border-bottom: 1px solid #eee;">
                    {{ $contact['tel_1'] ?? '' }}{{ $contact['tel_2'] ?? '' }}{{ $contact['tel_3'] ?? '' }}
                </td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 15px; border-bottom: 1px solid #eee;">住所</th>
                <td style="padding: 15px; border-bottom: 1px solid #eee;">
                    {{ $contact['address'] ?? '' }}
                </td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 15px; border-bottom: 1px solid #eee;">建物名</th>
                <td style="padding: 15px; border-bottom: 1px solid #eee;">
                    {{ $contact['building'] ?? '' }}
                </td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 15px; border-bottom: 1px solid #eee;">お問い合わせの種類</th>
                <td style="padding: 15px; border-bottom: 1px solid #eee;">
                    @php
                        $categories = [
                            '1' => '商品のお届けについて',
                            '2' => '商品の交換について',
                            '3' => '商品トラブル',
                            '4' => 'ショップへのお問い合わせ',
                            '5' => 'その他'
                        ];
                        echo $categories[$contact['category_id'] ?? ''] ?? '未選択';
                    @endphp
                </td>
            </tr>
            <tr>
                <th style="text-align: left; padding: 15px; border-bottom: 1px solid #eee;">お問い合わせ内容</th>
                <td style="padding: 15px; border-bottom: 1px solid #eee;">
                    {!! nl2br(e($contact['detail'] ?? '')) !!}
                </td>
            </tr>
        </table>
        
        {{-- 入力値を次のthanksアクションへ引き継ぐための隠しフィールド --}}
        @foreach($contact as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach

        <div style="text-align: center; margin-top: 40px;">
            <button type="submit" style="background: #8b7969; color: white; padding: 12px 80px; border: none; cursor: pointer; font-size: 16px;">送信</button>
            <br>
            <button type="button" onclick="history.back()" style="background: none; border: none; text-decoration: underline; margin-top: 20px; cursor: pointer; color: #666;">修正する</button>
        </div>
    </form>
</div>
@endsection