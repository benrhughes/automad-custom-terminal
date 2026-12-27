<?php defined('AUTOMAD') or die('Direct access not permitted!'); ?>
<h2>Tags</h2>
<@ newPagelist {
	template: @{ templateFilter | def ('post') }
} @>
<ul>
<@ foreach in filters @>
	<li>
		<a href="@{ urlTagLinkTarget | def (@{ :parent }) }?filter=@{ :filter }">#@{ :filter }</a>
	</li>
<@ end @>
</ul>
