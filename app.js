(() => {
const cfg=window.BOUDA_CONFIG||{}, $=id=>document.getElementById(id);
$("year").textContent=new Date().getFullYear();
const labels={lamb:"الخروف",veal:"العجل",poultry:"الدواجن",grill:"المرقاز"};
let rows=[],cat="all";
const esc=s=>String(s??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
function render(){let a=cat==="all"?rows:rows.filter(x=>x.category===cat);$("products").innerHTML=a.length?a.map(p=>`<article><small>${labels[p.category]||p.category} · ${p.is_available?"متوفر":"غير متوفر"}</small><h3>${esc(p.name_ar)}</h3><strong>${p.price_dzd==null?"السعر عند الاستفسار":new Intl.NumberFormat("fr-DZ").format(p.price_dzd)+" دج / كغ"}</strong></article>`).join(""):"لا توجد منتجات في هذا التصنيف."}
document.querySelectorAll("[data-cat]").forEach(b=>b.onclick=()=>{document.querySelectorAll("[data-cat]").forEach(x=>x.classList.remove("active"));b.classList.add("active");cat=b.dataset.cat;render()});
async function start(){
if(!window.supabase||!cfg.SUPABASE_URL||cfg.SUPABASE_URL.includes("YOUR-")||!cfg.SUPABASE_PUBLISHABLE_KEY||cfg.SUPABASE_PUBLISHABLE_KEY.includes("YOUR_")){$("notice").hidden=false;$("notice").textContent="أكمل إعداد config.js أولاً.";return}
const sb=window.supabase.createClient(cfg.SUPABASE_URL,cfg.SUPABASE_PUBLISHABLE_KEY);
const {data,error}=await sb.from("bouda_products").select("id,category,name_ar,price_dzd,is_available,updated_at").order("sort_order");
if(error){$("notice").hidden=false;$("notice").textContent="تعذّر تحميل الأسعار: "+error.message;return}
rows=data||[];render();$("updated").textContent="تم تحميل الأسعار";
}
start();
})();