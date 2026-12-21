<section id="npm" class="alt-bg">
    <div class="section-inner">
        <p class="section-eyebrow">NPM Package</p>
        <h2 class="section-heading font-display">Need local data? Skip the HTTP call.</h2>
        <p class="section-sub">`@@uselodger/nigeria-locations` ships the same dataset as this API inside a zero-dependency JavaScript/TypeScript package.</p>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem;margin-bottom:1.5rem;">
            <a href="https://www.npmjs.com/package/@@uselodger/nigeria-locations" target="_blank" rel="noopener" class="anatomy-note" style="text-decoration:none;display:block;">
                <p class="anatomy-note-title">npm package ↗</p>
                <p class="anatomy-note-text">Full README, version history, and install command on npmjs.com.</p>
            </a>
            <a href="https://github.com/JDD-Webmaster/geo-location/tree/main/packages/nigeria-locations" target="_blank" rel="noopener" class="anatomy-note" style="text-decoration:none;display:block;">
                <p class="anatomy-note-title">Source code ↗</p>
                <p class="anatomy-note-text">ESM, CommonJS, TypeScript declarations, and data build script.</p>
            </a>
            <a href="https://jdd-webmaster.github.io/geo-location/npm/" target="_blank" rel="noopener" class="anatomy-note" style="text-decoration:none;display:block;">
                <p class="anatomy-note-title">Extended guide ↗</p>
                <p class="anatomy-note-text">Detailed npm usage guide with every helper and option.</p>
            </a>
        </div>

        <div class="code-block"><button class="copy-btn" onclick="copyBlock(this)">Copy</button>
<pre style="font-size:0.74rem;line-height:1.75;color:#ccc;">npm install @@uselodger/nigeria-locations

import { getState, getLgas, getCountry, getCountryStates } from '@@uselodger/nigeria-locations';

getState('lagos');                    // slug, name, or NG-LA
getLgas({ state: 'Lagos' });          // LGAs in Lagos
getCountry('NG');                     // Nigeria metadata
getCountryStates('NG');               // 37 global-dataset states</pre>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1rem;margin-top:1.5rem;">
            <div class="anatomy-note" style="margin-top:0;">
                <p class="anatomy-note-title">What is bundled</p>
                <p class="anatomy-note-text">37 states + FCT, 764 LGAs, 6 geo zones, 250 countries, 5,084 global states/provinces, postal codes, and Haversine helpers.</p>
            </div>
            <div class="anatomy-note" style="margin-top:0;">
                <p class="anatomy-note-title">When to use the API instead</p>
                <p class="anatomy-note-text">Use this hosted API for geocoding, road routing, or non-JS clients. For JS/TS lookups, the npm package is faster and works offline.</p>
            </div>
        </div>

        <div class="hero-actions" style="margin-top:2rem;">
            <a href="https://www.npmjs.com/package/@@uselodger/nigeria-locations" target="_blank" rel="noopener" class="btn-primary">View package on npm →</a>
            <a href="#endpoints" class="btn-ghost">Back to API endpoints</a>
        </div>
    </div>
</section>
