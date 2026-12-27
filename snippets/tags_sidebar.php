<?php defined('AUTOMAD') or die('Direct access not permitted!'); ?>
<h3>Tags</h3>
<@ newPagelist {
	filter: @{ ?filter }, 
	template: @{ templateFilter | def ('post') }
} @>

<@ if not @{ ?filter } @>
	<a href="@{ url }"><strong>@{ labelShowAll | def ('Show all') }</strong></a>
<@ else @>
	<a href="@{ url }">@{ labelShowAll | def ('Show all') }</a>
<@ end @>
|
<@ foreach in filters @>
	<a 
	href="@{ urlTagLinkTarget | def (@{ :parent }) }?filter=@{ :filter }"
	><@ if @{ ?filter } = @{ :filter} @>
		<strong>#@{ :filter }</strong>
	<@ else @>
		#@{ :filter }
	<@ end @></a>
<@ end @>

<form class="search-form" action="@{ urlTagLinkTarget | def (@{ :parent }) }" class="form-group">
					<input 
					type="search" 
					name="search" 
					placeholder="@{ placeholderSearch | def ('Search') }"
					value="@{ ?search }"
					>
				</form>
<!--
<ul>
<@ foreach in filters @>
	<li>
		<a href="@{ urlTagLinkTarget | def (@{ :parent }) }?filter=@{ :filter }">#@{ :filter }</a>
	</li>
<@ end @>
</ul>
-->
