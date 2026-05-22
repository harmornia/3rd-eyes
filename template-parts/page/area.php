<?php
global $parent_slug;
if (is_page('area')) {
	?>

	<!-- 対応エリア一覧 -->
	<div id="index" class="section section_index"><div class="section_inner"><div class="delay">
		<div class="content">
			<div class="column">
				<div class="grid grid_2">
						<div class="grid_item linkarea">
							<figure><img
									src="<?php echo mlib('area_index-01.jpg'); ?>"
									alt="カメラ・LAN工事"></figure>
							<h3><span class="underline"><a href="/area/camera/">カメラ・LAN工事</a></span></h3>
						</div>
						<!-- // grid_item -->
						<div class="grid_item linkarea">
							<figure><img
									src="<?php echo mlib('area_index-02.jpg'); ?>"
									alt="モニター・プロジェクター工事"></figure>
							<h3><span class="underline"><a href="/area/display/">モニター・<br
											class="sp">プロジェクター工事</a></span></h3>
						</div>
						<!-- // grid_item -->
						<div class="grid_item linkarea">
							<figure><img
									src="<?php echo mlib('area_index-03.jpg'); ?>"
									alt="アクセスポイント工事"></figure>
							<h3><span class="underline"><a href="/area/accesspoint/">アクセスポイント工事</a></span></h3>
						</div>
						<!-- // grid_item -->
						<div class="grid_item linkarea">
							<figure><img
									src="<?php echo mlib('area_index-04.jpg'); ?>"
									alt="ネットワークサポート"></figure>
							<h3><span class="underline"><a href="/area/network/">ネットワークサポート</a></span></h3>
						</div>
						<!-- // grid_item -->
					</div>
				<!-- // grid / grid_2 -->
			</div>
			<!-- // column -->
		</div>
		<!-- // content -->
		<div class="content align_center">
			<p>映像の不具合・故障やトラブルのサポート詳細はこちら</p>
			<div class="btn_blue"><a href="/support/?id=9">サポート</a></div>
		</div>
		<!-- // content -->
	</div></div></div>

	<?php
} elseif (strcmp($parent_slug, "area") === 0) {
	?>

	<div class="localnav_link">
			<ul>
				<li><a href="/area/camera/">カメラ・LAN工事</a></li>
				<li><a href="/area/display/">モニター・プロジェクター工事</a></li>
				<li><a href="/area/accesspoint/">アクセスポイント工事</a></li>
				<li><a href="/area/network/">ネットワークサポート</a></li>
			</ul>
	</div>
	<!-- // localnav_link -->

	<?php
    if (is_page('area/camera')) {
		?>

	<div id="section_area" class="section section_area"><div class="section_inner wrap_md"><div class="delay">
		<div class="headline">
			<h2>カメラ・LAN工事</h2>
		</div>
		<!-- // headline -->
		<div class="content">
			<dl>
				<dt>対応エリア</dt>
				<dd>全国対応(離島は別途相談)</dd>
			</dl>

			<div class="headbar"><h3>カメラ工事</h3></div>
			<dl>
				<dt>対象</dt>
				<dd>物販店・飲食店・オフィス・工事等</dd>
				<dt>種類</dt>
				<dd>アナログカメラシステム・ネットワークカメラシステム・ASPカメラシステム・LIVEカメラシステム</dd>
				<dt>メーカー</dt>
				<dd>パナソニック、日立、その他国内外メーカーに対応</dd>
				<dt>納期</dt>
				<dd>規模と機器納期により異なりますが、即日～1週間程度となります<br />※メーカー都合の場合は別途協議になります。</dd>
			</dl>
			<div class="headbar"><h3>LAN工事</h3></div>
			<dl>
				<dt>対象</dt>
				<dd>物販店・飲食店・オフィス・工事等</dd>
				<dt>種類</dt>
				<dd>POS用、アクセスポイント、オフィスネットワークなど</dd>
				<dt>納期</dt>
				<dd>規模と機器納期により異なりますが、即日～1週間程度となります<br />※メーカー都合の場合は別途協議になります。</dd>
			</dl>

		</div>
		<!-- // content -->
	</div></div></div>
	<!-- // section_area -->

	<?php
	} elseif (is_page('area/display')) {
    ?>

	<div id="section_area" class="section section_area"><div class="section_inner wrap_md"><div class="delay">

		<div class="headline">
			<h2>モニター・プロジェクター工事</h2>
		</div>
		<!-- // headline -->

		<div class="content">
			<dl>
				<dt>対応エリア</dt>
				<dd>全国対応(離島は別途相談)</dd>
			</dl>
			<div class="headbar"><h3>モニター工事</h3></div>
			<dl>
				<dt>対象</dt>
				<dd>物販店・飲食店・オフィス・工事等</dd>
				<dt>種類</dt>
				<dd>壁掛型・天吊型(専用金具での設置)</dd>
				<dt>メーカー</dt>
				<dd>各メーカーに対応</dd>
				<dt>納期</dt>
				<dd>規模と機器納期により異なりますが、即日～1週間程度となります<br />※メーカー都合の場合は別途協議になります。</dd>
			</dl>
			<div class="headbar"><h3>プロジェクター工事</h3></div>
			<dl>
				<dt>対象</dt>
				<dd>物販店・飲食店・オフィス・工事等</dd>
				<dt>種類</dt>
				<dd>スクリーン設置、本体据置型、本体天吊型(天吊型は専用金具が必要となります)</dd>
				<dt>メーカー</dt>
				<dd>各メーカーに対応</dd>
				<dt>納期</dt>
				<dd>規模と機器納期により異なりますが、即日～1週間程度となります<br />※メーカー都合の場合は別途協議になります。</dd>
			</dl>


		</div>
		<!-- // content -->

	</div></div></div>
	<!-- // section_area -->

	<?php
    } elseif (is_page('area/accesspoint')) {
    ?>

	<div id="section_area" class="section section_area"><div class="section_inner wrap_md"><div class="delay">

		<div class="headline">
			<h2>アクセスポイント工事</h2>
		</div>
		<!-- // headline -->

		<div class="content">
			<dl>
				<dt>対応エリア</dt>
				<dd>全国対応(離島は別途相談)</dd>
			</dl>
			<div class="headbar"><h3>アクセスポイント工事</h3></div>
			<dl>
				<dt>対象</dt>
				<dd>物販店・飲食店・オフィス・工事等</dd>
				<dt>種類</dt>
				<dd>無線LAN、業務用・公共用無線LANなど</dd>
				<dt>メーカー</dt>
				<dd>各メーカーに対応</dd>
				<dt>納期</dt>
				<dd>規模と機器納期により異なりますが、即日～1週間程度となります<br />※メーカー都合の場合は別途協議になります。</dd>
			</dl>
		</div>
		<!-- // content -->

	</div></div></div>
	<!-- // section_area -->
	
	<?php
    } elseif (is_page('area/network')) {
    ?>

	<div id="section_area" class="section section_area"><div class="section_inner wrap_md"><div class="delay">

		<div class="headline">
			<h2>ネットワークサポート</h2>
		</div>
		<!-- // headline -->

		<div class="content">

			<dl>
				<dt>対応エリア</dt>
				<dd>全国対応(離島は別途相談)</dd>
			</dl>
			<div class="headbar"><h3>ネットワークサポート</h3></div>
			<dl>
				<dt>対象</dt>
				<dd>物販店・飲食店・オフィス・工事等</dd>
				<dt>種類</dt>
				<dd>各回線の導入設定(ルーターなど)やネットワークカメラなどの設定、ネットワークトラブル対応など</dd>
				<dt>メーカー</dt>
				<dd>各回線、各メーカーに対応</dd>
				<dt>納期</dt>
				<dd>規模と機器納期により異なりますが、即日～1週間程度となります<br />※メーカー都合の場合は別途協議になります。</dd>
			</dl>
		</div>
		<!-- // content -->

	</div></div></div>
	<!-- // section_area -->
	 
	<?php
    }
        ?>
	<?php
}
