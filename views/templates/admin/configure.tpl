<div class="buhoc-admin">
  <header class="bs-header"><img src="{$bls.logo|escape:'htmlall':'UTF-8'}" alt="Buhoc"><div><span class="bs-eyebrow">{l s='BUHOC · CATALOG' mod='buhoclistsizes'} · v{$bls.version|escape:'htmlall':'UTF-8'}</span><h1>{l s='Sizes in product lists' mod='buhoclistsizes'}</h1></div><span class="bs-shop">{$bls.shop|escape:'htmlall':'UTF-8'}</span></header>

  {foreach $bls.messages as $message}
    <div class="alert alert-{$message.type|escape:'htmlall':'UTF-8'}">{$message.text|escape:'htmlall':'UTF-8'}</div>
  {/foreach}

  <form method="post" action="{$bls.action|escape:'htmlall':'UTF-8'}">
    <div class="bls-card">
      <h2>{l s='What to show' mod='buhoclistsizes'}</h2>

      <div class="bls-row">
        <label for="bls-group">{l s='Attribute group' mod='buhoclistsizes'}</label>
        <div>
          <select id="bls-group" name="BUHOCLISTSIZES_GROUP" class="form-control" style="max-width:360px">
            <option value="0">{l s='— None (module off) —' mod='buhoclistsizes'}</option>
            {foreach $bls.groups as $g}
              <option value="{$g.id|escape:'htmlall':'UTF-8'}"{if $g.id == $bls.group} selected{/if}>{$g.name|escape:'htmlall':'UTF-8'} ({$g.n_values|escape:'htmlall':'UTF-8'}){if $g.is_color_group} · {l s='colour' mod='buhoclistsizes'}{/if}</option>
            {/foreach}
          </select>
          <small>{l s='Usually "Size". The theme already shows the colour group, so choose another one.' mod='buhoclistsizes'}</small>
        </div>
      </div>

      <div class="bls-row">
        <label>{l s='Sold-out sizes' mod='buhoclistsizes'}</label>
        <div>
          <label class="bls-radio"><input type="radio" name="BUHOCLISTSIZES_OUT_OF_STOCK" value="strike"{if $bls.out_of_stock == 'strike'} checked{/if}> {l s='Show them crossed out' mod='buhoclistsizes'}</label>
          <label class="bls-radio"><input type="radio" name="BUHOCLISTSIZES_OUT_OF_STOCK" value="hide"{if $bls.out_of_stock == 'hide'} checked{/if}> {l s='Hide them' mod='buhoclistsizes'}</label>
          <label class="bls-radio"><input type="radio" name="BUHOCLISTSIZES_OUT_OF_STOCK" value="show"{if $bls.out_of_stock == 'show'} checked{/if}> {l s='Show them like the others' mod='buhoclistsizes'}</label>
          <small>{if $bls.stock_management}{l s='A size is available when one of its combinations has stock or can be ordered without stock.' mod='buhoclistsizes'}{else}{l s='Stock management is disabled in this shop: every size is shown as available.' mod='buhoclistsizes'}{/if}</small>
        </div>
      </div>

      <div class="bls-row">
        <label for="bls-max">{l s='Sizes per product' mod='buhoclistsizes'}</label>
        <div>
          <input id="bls-max" type="number" min="0" max="50" name="BUHOCLISTSIZES_MAX" value="{$bls.max|escape:'htmlall':'UTF-8'}" class="form-control" style="max-width:120px">
          <small>{l s='The rest is shown as "+3". 0 = all of them.' mod='buhoclistsizes'}</small>
        </div>
      </div>

      <div class="bls-row">
        <label>{l s='Text before the sizes' mod='buhoclistsizes'}</label>
        <div>
          <div class="bls-langs">
            {foreach $bls.languages as $language}
              <div><span>{$language.iso|upper|escape:'htmlall':'UTF-8'}</span><input type="text" name="BUHOCLISTSIZES_LABEL_{$language.id|escape:'htmlall':'UTF-8'}" value="{$language.label|escape:'htmlall':'UTF-8'}" class="form-control" placeholder="{l s='Optional, e.g. Sizes:' mod='buhoclistsizes'}"></div>
            {/foreach}
          </div>
        </div>
      </div>
    </div>

    <div class="bls-card">
      <h2>{l s='Where to show it' mod='buhoclistsizes'}</h2>
      <div class="bls-row">
        <label>{l s='Position' mod='buhoclistsizes'}</label>
        <div>
          <label class="bls-radio"><input type="radio" name="BUHOCLISTSIZES_AUTO" value="1"{if $bls.auto} checked{/if}> {l s='Automatic, under the price (hook displayProductListReviews). Works with Classic, Hummingbird and most themes.' mod='buhoclistsizes'}</label>
          <label class="bls-radio"><input type="radio" name="BUHOCLISTSIZES_AUTO" value="0"{if !$bls.auto} checked{/if}> {l s='Only where I add this code in the product miniature of my theme:' mod='buhoclistsizes'}</label>
          <span class="bls-code">{$bls.hook_code|escape:'htmlall':'UTF-8'}</span>
          <small>{l s='The miniature is usually templates/catalog/_partials/miniatures/product.tpl. Edit it in a child theme so updates do not remove it.' mod='buhoclistsizes'}</small>
        </div>
      </div>
      <div class="bls-row">
        <label>{l s='Example' mod='buhoclistsizes'}</label>
        <div class="bls-preview buhoc-sizes" style="justify-content:flex-start">
          <span class="buhoc-sizes__item">S</span><span class="buhoc-sizes__item">M</span><span class="buhoc-sizes__item buhoc-sizes__item--out">L</span><span class="buhoc-sizes__item">XL</span>
        </div>
      </div>
    </div>

    <button type="submit" name="submitBuhoclistsizes" value="1" class="btn btn-primary"><i class="material-icons">save</i> {l s='Save' mod='buhoclistsizes'}</button>
  </form>

  <footer class="bs-footer">{l s='Developed by' mod='buhoclistsizes'} <strong>Buhoc</strong> · {l s='Sizes in product lists' mod='buhoclistsizes'} {$bls.version|escape:'htmlall':'UTF-8'} · <a href="https://www.buhoc.com/" target="_blank" rel="noopener">buhoc.com</a></footer>
</div>
