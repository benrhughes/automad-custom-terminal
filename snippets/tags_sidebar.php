<?php defined('AUTOMAD') or die('Direct access not permitted!'); ?>
<@ newPagelist {
	template: @{ templateFilter | def ('post') }
} @>
<@ foreach in filters @>
	<a href="@{ urlTagLinkTarget | def (@{ :parent }) }?filter=@{ :filter }">#@{ :filter }</a>
<@ end @>
