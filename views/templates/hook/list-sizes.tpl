<div class="buhoc-sizes">
  {if $buhoc_sizes.label}<span class="buhoc-sizes__label">{$buhoc_sizes.label|escape:'htmlall':'UTF-8'}</span>{/if}
  {foreach $buhoc_sizes.items as $size}
    <span class="buhoc-sizes__item{if !$size.available} buhoc-sizes__item--out{/if}"{if !$size.available} title="{l s='Out of stock' mod='buhoclistsizes'}"{/if}>{$size.name|escape:'htmlall':'UTF-8'}</span>
  {/foreach}
  {if $buhoc_sizes.more}<span class="buhoc-sizes__more">+{$buhoc_sizes.more|escape:'htmlall':'UTF-8'}</span>{/if}
</div>
