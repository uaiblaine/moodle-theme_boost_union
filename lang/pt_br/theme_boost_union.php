<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Theme Boost Union - Language pack
 *
 * @package    theme_boost_union
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Let codechecker ignore some sniffs for this file as it is perfectly well ordered, just not alphabetically.
// phpcs:disable moodle.Files.LangFilesOrdering.UnexpectedComment
// phpcs:disable moodle.Files.LangFilesOrdering.IncorrectOrder

// General.
$string['pluginname'] = 'Boost Union';
$string['choosereadme'] = 'O tema Boost Union é um tema filho aprimorado do Boost que visa, por um lado, tornar o Boost simplesmente mais configurável e, por outro lado, fornecer recursos adicionais úteis para a operação diária do Moodle para administradores, professores e estudantes. O Boost Union é mantido pela Moodle an Hochschulen e.V., em cooperação com a ssystems GmbH, juntamente com a bdecent GmbH e a lern.link GmbH';
$string['configtitle'] = 'Boost Union';
$string['githubissueslink'] = '<a href="https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/issues">Problemas no Github</a>';
$string['warningboostunioninactive'] = 'O Boost Union (ou um tema filho do Boost Union) atualmente <em>não</em> é o tema ativo. As configurações nestas páginas não terão efeito se você não <a href="{$a->url}">tornar o Boost Union o tema ativo</a> ou permitir que o Boost Union seja usado como tema de categoria / curso / usuário / coorte.';

// General select options.
$string['never'] = 'Nunca';
$string['always'] = 'Sempre';
$string['auto'] = 'Automaticamente';
$string['bycapability'] = 'Controlado por permissão';
$string['nochange'] = 'Sem alteração';
$string['show'] = 'Mostrar';
$string['hide'] = 'Ocultar';
$string['forguestsonly'] = 'Apenas para visitantes e usuários não autenticados';
$string['showastext'] = 'Mostrar como texto';
$string['showasbadge'] = 'Mostrar como distintivo (badge)';
$string['imageposition_center_center'] = 'Centralizado horizontal e verticalmente';
$string['imageposition_center_top'] = 'Centralizado horizontalmente, superior verticalmente';
$string['imageposition_center_bottom'] = 'Centralizado horizontalmente, inferior verticalmente';
$string['imageposition_left_top'] = 'À esquerda horizontalmente, superior verticalmente';
$string['imageposition_left_center'] = 'À esquerda horizontalmente, centralizado verticalmente';
$string['imageposition_left_bottom'] = 'À esquerda horizontalmente, inferior verticalmente';
$string['imageposition_right_top'] = 'À direita horizontalmente, superior verticalmente';
$string['imageposition_right_center'] = 'À direita horizontalmente, centralizado verticalmente';
$string['imageposition_right_bottom'] = 'À direita horizontalmente, inferior verticalmente';
$string['logininstructionposition_between'] = 'Entre a introdução e o widget do provedor de autenticação';
$string['logininstructionposition_below'] = 'Abaixo do widget do provedor de autenticação';
$string['logindividertypeoption_none'] = 'Nenhum';
$string['logindividertypeoption_margin'] = 'Apenas mais espaço';
$string['logindividertypeoption_line'] = 'Linha sólida';
$string['logindividertypeoption_linewithor'] = 'Linha com OU';
$string['buttoncolorprimaryfilled'] = 'Primário (Preenchido)';
$string['buttoncolorsecondaryfilled'] = 'Secundário (Preenchido)';
$string['buttoncolorprimaryoutline'] = 'Primário (Contorno)';
$string['buttoncolorsecondaryoutline'] = 'Secundário (Contorno)';
$string['buttoncolorlightmoodleoutline'] = 'Moodle Claro Secundário (Contorno)';
$string['buttonsizesmall'] = 'Pequeno';
$string['buttonsizemedium'] = 'Médio';
$string['buttonsizelarge'] = 'Grande';
$string['bootstrap0to5_0'] = '0 (Nenhum)';
$string['bootstrap0to5_1'] = '1 (Extra pequeno)';
$string['bootstrap0to5_2'] = '2 (Pequeno)';
$string['bootstrap0to5_3'] = '3 (Médio)';
$string['bootstrap0to5_4'] = '4 (Grande)';
$string['bootstrap0to5_5'] = '5 (Extra grande)';
$string['horizontalalignment_left'] = 'Esquerda';
$string['horizontalalignment_center'] = 'Centralizado';
$string['horizontalalignment_right'] = 'Direita';
$string['pagelayout_admin'] = 'Páginas de administração';
$string['pagelayout_base'] = 'Layout base';
$string['pagelayout_course'] = 'Páginas principais de cursos';
$string['pagelayout_coursecategory'] = 'Páginas de categorias de cursos';
$string['pagelayout_frontpage'] = 'Página inicial do site';
$string['pagelayout_incourse'] = 'Subpáginas do curso / Páginas de atividades';
$string['pagelayout_login'] = 'Página de login';
$string['pagelayout_mycourses'] = 'Meus cursos';
$string['pagelayout_mydashboard'] = 'Painel';
$string['pagelayout_mypublic'] = 'Perfis de usuário';
$string['pagelayout_report'] = 'Páginas de relatórios';
$string['pagelayout_standard'] = 'Layout padrão';

// Course overrides: General strings.
$string['courseoverride'] = 'Adicionar também às configurações do curso';
$string['courseoverride_desc'] = 'As configurações do Boost Union nesta seção oferecem a possibilidade de sobrepor a configuração global (definida aqui) em cada curso. Assim que você marcar a caixa \'Adicionar também às configurações do curso\' para uma configuração, ela será adicionada ao formulário de configurações do curso, onde professores, gerentes e administradores (ou qualquer outro papel ao qual você conceda a permissão {$a->capability}) podem sobrepor a configuração global individualmente para cada curso. Se você não marcar a caixa, a configuração não será adicionada ao formulário do curso e a configuração global sempre será aplicada.';
$string['useglobaldefault'] = 'Usar padrão global ({$a})';
$string['nocourseoverride'] = 'Esta configuração não pode ser sobreposta nas configurações do curso.';

// Settings: General strings.
$string['dontchange'] = 'Não alterar nada';
$string['tertiarysettings'] = 'Lista de páginas de configurações do Boost Union';
$string['settingoverridenotificationtitle'] = 'Possíveis sobreposições de configurações';
$string['settingoverrideactioninfo'] = 'Explicar possíveis sobreposições de configurações';
$string['settingoverrideactionflavours'] = 'Gerenciar flavours (variantes)';
$string['settingoverrideactionmwp'] = 'Gerenciar marcas de inquilinos (tenants)';
$string['settingoverridemodallms'] = '<strong>Flavours (Variantes)</strong><br />Os flavours do Boost Union oferecem a possibilidade de sobrepor configurações específicas de aparência (look & feel) do Moodle em contextos específicos. Aqui, a configuração global padrão é definida. E com os flavours, você pode diferenciar a configuração para contextos ou grupos de usuários específicos. Clique no ícone \'Gerenciar flavours\' para ir à página de gerenciamento de flavours e definir um flavour.';
$string['settingoverridemodalmwp'] = '<strong>Marcas de inquilinos (tenants)</strong><br />As marcas de inquilinos do Boost Union oferecem a possibilidade de sobrepor configurações específicas de aparência (look & feel) do Moodle para inquilinos específicos. Aqui, a configuração global padrão é definida. E com as marcas de inquilinos, você pode diferenciar a configuração para inquilinos específicos. Clique no ícone \'Gerenciar marcas de inquilinos\' para ir à página de gerenciamento de inquilinos e definir uma marca.';
$string['settingoverridemodallmsmwp'] = '<strong>Ordem de precedência</strong><br />Se você tiver definido tanto flavours quanto sobreposições de inquilino para uma configuração específica do Boost Union, a sobreposição do flavour terá precedência sobre a sobreposição da marca do inquilino.';
$string['settingoverridelms'] = 'Esta configuração pode ser sobreposta nos flavours do Boost Union.';
$string['settingoverridelmsmwp'] = 'Esta configuração pode ser sobreposta nas marcas de inquilinos e nos flavours do Boost Union.';
$string['settingoverridemwp'] = 'Esta configuração pode ser sobreposta nas marcas de inquilinos.';
$string['settingsupplementlms'] = 'Esta configuração pode ser complementada nos flavours do Boost Union.';
$string['settingsupplementlmsmwp'] = 'Esta configuração pode ser complementada nas marcas de inquilinos e nos flavours do Boost Union.';
$string['settingsupplementmwp'] = 'Esta configuração pode ser complementada nas marcas de inquilinos.';

// Settings: Overview page.
$string['settingsoverview'] = 'Visão geral das configurações';
$string['settingsoverview_title'] = 'Visão geral das configurações do Boost Union';
$string['settingsoverview_look_desc'] = 'Configurações para a identidade visual do seu site Moodle estão localizadas aqui: Cores, ícones, imagens, dimensionamento e, claro, SCSS personalizado.';
$string['settingsoverview_feel_desc'] = 'Configurações para o comportamento geral do seu site Moodle estão localizadas aqui: Itens de navegação, auxiliares de navegação, blocos e links.';
$string['settingsoverview_content_desc'] = 'Configurações para o conteúdo global do seu site Moodle estão localizadas aqui: Rodapé, páginas estáticas, banners informativos, blocos de publicidade e sliders.';
$string['settingsoverview_functionality_desc'] = 'Configurações para funcionalidades adicionais úteis globais ou relacionadas a cursos no seu site Moodle estão localizadas aqui.';
$string['settingsoverview_accessibility_desc'] = 'Configurações para funcionalidades relacionadas à acessibilidade no seu site Moodle estão localizadas aqui.';
$string['settingsoverview_flavours_desc'] = 'Com flavours, você pode diversificar a aparência do seu site Moodle entre coortes e/ou categorias de curso.';
$string['settingsoverview_snippets_desc'] = 'Com snippets SCSS, você pode habilitar recursos visuais extras ou correções estéticas no seu site Moodle.';
$string['settingsoverview_smartmenus_desc'] = 'Com menus inteligentes (smart menus), você pode estender os itens de navegação do seu site Moodle no menu principal e no menu do usuário, além de introduzir um menu inferior ou superior.';
$string['settingsoverview_recommendations_desc'] = 'As recomendações destacam configurações relevantes do núcleo do Moodle, do Boost Union e de plugins de terceiros para permitir uma configuração mais robusta do Boost Union.';
$string['settingsoverview_all'] = 'Todas as configurações em uma página';
$string['settingsoverview_all_desc'] = 'Aqui você pode abrir a página de configurações de categoria padrão do Moodle para o Boost Union, que exibe todas as configurações em uma única página. Mas atenção: ela é bastante carregada.';

// Settings: Look page.
$string['configtitlelook'] = 'Aparência';

// Settings: General settings tab.
// ... Section: Theme presets.
$string['presetheading'] = 'Predefinições de tema (Presets)';
$string['presetheading_desc'] = 'As predefinições de tema podem ser usadas para alterar drasticamente a aparência do tema. O Boost Union não reimplementa a configuração de predefinição de tema. Se você deseja usar predefinições de tema, configure-as diretamente no Boost. O Boost Union herdará e usará a predefinição configurada.';
$string['presetbutton'] = 'Definir predefinição de tema no Boost';

// Settings: SCSS tab.
$string['scsstab'] = 'SCSS';
// ... Section: Raw SCSS.
$string['scssheading'] = 'SCSS bruto';

// ... Section: External SCSS.
$string['extscssheading'] = 'SCSS externo';
$string['extscssheading_desc'] = 'Além das configurações de SCSS bruto acima, o Boost Union pode carregar SCSS de uma fonte externa. Ele é incluído antes do código SCSS definido acima, o que significa que você pode gerenciar uma base de código SCSS externa centralizada e ainda complementá-la com adições locais de SCSS.';
$string['extscssheading_instr'] = 'Instruções:';
$string['extscssheading_drop'] = 'Se o Boost Union não conseguir buscar o arquivo SCSS externo por qualquer motivo, ele simplesmente ignorará o arquivo SCSS externo para evitar problemas na compilação do SCSS e telas quebradas.';
$string['extscssheading_structure'] = 'O SCSS externo deve ser fornecido como um arquivo de texto simples, sem cabeçalhos ou rodapés, contendo apenas o código SCSS.';
$string['extscssheading_prepost'] = 'Assim como as configurações de SCSS bruto acima, o SCSS externo é dividido em duas partes: Pre e Post SCSS. O Pre SCSS pode ser usado para inicializar variáveis SCSS, enquanto o Post SCSS é usado para o seu código SCSS propriamente dito.';
$string['extscssheading_sources'] = 'Você pode configurar o Boost Union para buscar o arquivo SCSS externo a partir de uma URL pública de download (que será acessada e baixada com uma requisição cURL não autenticada) ou a partir de um repositório privado do GitHub (que será acessado e baixado usando um token da API do GitHub).';
$string['extscssheading_task'] = 'Existe uma <a href="{$a}">tarefa agendada theme_boost_union\task\purge_cache</a> que fica desativada por padrão, mas que você pode ativar caso queira que o Boost Union busque e compile periodicamente o código SCSS externo.';
$string['invalidurl'] = 'A URL informada é inválida';
// ... ... Setting: External SCSS source.
$string['extscsssource'] = 'Fonte do SCSS externo';
$string['extscsssource_desc'] = 'Escolha o tipo de fonte de onde deseja buscar o SCSS externo.';
$string['extscsssourcenone'] = 'Nenhum';
$string['extscsssourcedownload'] = 'URL pública de download';
$string['extscsssourcegithub'] = 'Repositório privado do GitHub';
// ... ... Setting: External Pre SCSS download URL.
$string['extscssurlpre'] = 'URL pública de download do Pre SCSS externo';
$string['extscssurlpre_desc'] = 'A URL pública de download de onde o Pre SCSS externo deve ser buscado.';
// ... ... Setting: External Post SCSS download URL.
$string['extscssurlpost'] = 'URL pública de download do Post SCSS externo';
$string['extscssurlpost_desc'] = 'A URL pública de download de onde o Post SCSS externo deve ser buscado.';
// ... ... Setting: External SCSS Github API token.
$string['extscssgithubtoken'] = 'Token da API do GitHub para SCSS externo';
$string['extscssgithubtoken_desc'] = 'O token da API do GitHub que será usado para buscar o código SCSS do repositório privado especificado do GitHub.';
$string['extscssgithubtoken_docs'] = 'Acesse suas <a href="https://github.com/settings/tokens">configurações de token do GitHub</a> para gerar um token de API e ver a documentação oficial.';
// ... ... Setting: External SCSS Github API user.
$string['extscssgithubuser'] = 'Usuário/Organização da API do GitHub para SCSS externo';
$string['extscssgithubuser_desc'] = 'O usuário ou organização do GitHub proprietário do repositório privado do GitHub.';
$string['extscssgithubuser_example'] = 'Exemplo: Se você consegue ver o arquivo em sua conta do GitHub em https://github.com/moodle-an-hochschulen/moodle-theme_boost_union-extscsstest/blob/main/extscss.scss, o usuário será <em>moodle-an-hochschulen</em>.';
// ... ... Setting: External SCSS Github API repository.
$string['extscssgithubrepo'] = 'Repositório da API do GitHub para SCSS externo';
$string['extscssgithubrepo_desc'] = 'O repositório privado do GitHub onde os arquivos SCSS estão localizados.';
$string['extscssgithubrepo_example'] = 'Exemplo: Se você consegue ver o arquivo em sua conta do GitHub em https://github.com/moodle-an-hochschulen/moodle-theme_boost_union-extscsstest/blob/main/extscss.scss, o repositório será <em>moodle-theme_boost_union-extscsstest</em>.';
// ... ... Setting: External Pre SCSS Github file path.
$string['extscssgithubprefilepath'] = 'Caminho do arquivo Pre SCSS no GitHub';
$string['extscssgithubprefilepath_desc'] = 'O caminho dentro do repositório privado do GitHub onde o arquivo Pre SCSS está localizado.';
$string['extscssgithubfilepath_example'] = 'Exemplo: Se você consegue ver o arquivo em sua conta do GitHub em https://github.com/moodle-an-hochschulen/moodle-theme_boost_union-extscsstest/blob/main/extscss.scss, o caminho do arquivo será <em>/extscss.scss</em>.';
// ... ... Setting: External Post SCSS Github file path.
$string['extscssgithubpostfilepath'] = 'Caminho do arquivo Post SCSS no GitHub';
$string['extscssgithubpostfilepath_desc'] = 'O caminho dentro do repositório privado do GitHub onde o arquivo Post SCSS está localizado.';
// ... ... Setting: External SCSS validation.
$string['extscssvalidationsetting'] = 'Validação do SCSS externo';
$string['extscssvalidationsetting_desc'] = 'Se esta configuração estiver ativada, o SCSS externo será validado para verificar se pode ser compilado antes de ser adicionado à pilha de SCSS. O código SCSS externo que não puder ser compilado será ignorado silenciosamente e não será utilizado. No entanto, esta validação é executada somente no código SCSS externo isolado, e não na pilha de SCSS combinada resultante da integração. Isso significa que, assim que você usar variáveis SCSS do Moodle core ou do Bootstrap em seu SCSS externo, deverá desativar a validação e verificar manualmente se o código SCSS é válido para evitar falhas visuais no frontend.';

// Settings: Page tab.
$string['pagetab'] = 'Página';
// ... Section: Page width.
$string['pagewidthheading'] = 'Largura da página';
// ... ... Setting: Course content max width.
$string['coursecontentmaxwidthsetting'] = 'Largura máxima do conteúdo do curso';
$string['coursecontentmaxwidthsetting_desc'] = 'Com esta configuração, você pode sobrepor a largura do conteúdo do curso do Moodle sem modificações manuais de SCSS. Esta largura é usada como largura de página para as páginas de curso e dentro de várias atividades. Por padrão, o Moodle usa uma largura máxima de conteúdo de curso de 830px. Você pode inserir outros valores baseados em pixels como 1200px, mas também pode inserir valores baseados em porcentagem como 100% ou um valor de largura de viewport como 90vw.';
// ... Section: Drawer width.
$string['drawerwidthheading'] = 'Largura da gaveta';
// ... ... Setting: Course content max width.
$string['courseindexdrawerwidthsetting'] = 'Largura da gaveta de índice do curso';
$string['courseindexdrawerwidthsetting_desc'] = 'Com esta configuração, você pode sobrepor a largura da gaveta de índice do curso do Moodle sem modificações manuais de SCSS. Por padrão, o Moodle usa uma largura da gaveta de índice do curso de 285px. Você pode inserir outros valores baseados em pixels como 320px, mas valores com outras unidades, como porcentagens ou valores baseados em largura de viewport, não funcionarão.';
// ... ... Setting: Medium content max width.
$string['blockdrawerwidthsetting'] = 'Largura da gaveta de blocos';
$string['blockdrawerwidthsetting_desc'] = 'Com esta configuração, você pode sobrepor a largura da gaveta de blocos do Moodle sem modificações manuais de SCSS. Por padrão, o Moodle usa uma largura máxima média de conteúdo de 315px. Você pode inserir outros valores baseados em pixels como 400px, mas valores com outras unidades, como porcentagens ou valores baseados em largura de viewport, não funcionarão.';

// Settings: Site branding tab.
$string['sitebrandingtab'] = 'Identidade visual do site';
// ... Section: Logos.
$string['logosheading'] = 'Logotipos';
// ... ... Setting: Logo.
$string['logosetting'] = 'Logotipo';
$string['logosetting_desc'] = 'Aqui você pode enviar um logotipo completo para ser usado como decoração. Esta imagem é usada especialmente na página de login. Esta imagem pode ter uma resolução bem alta porque será redimensionada para uso.';
// ... ... Setting: Compact logo.
$string['logocompactsetting'] = 'Logotipo compacto';
$string['logocompactsetting_desc'] = 'Aqui você pode enviar uma versão compacta do mesmo logotipo acima, como um emblema, brasão ou ícone. Esta imagem é usada especialmente na barra de navegação no topo de cada página do Moodle. A imagem deve ser legível mesmo em tamanhos pequenos.';
// ... Section: Favicon.
$string['faviconheading'] = 'Favicon';
// ... ... Setting: Favicon
$string['faviconsetting'] = 'Favicon';
$string['faviconsetting_desc'] = 'Aqui você pode enviar uma imagem personalizada (formato .ico ou .png) que o navegador exibirá como o favicon do seu site Moodle. Se nenhum favicon personalizado for enviado, um favicon padrão do Moodle será usado.';
// ... Section: Background images.
$string['backgroundimagesheading'] = 'Imagens de fundo gerais';
// ... ... Setting: Background image
$string['backgroundimagesetting'] = 'Imagem de fundo';
$string['backgroundimagesetting_desc'] = 'Aqui você pode enviar uma imagem personalizada para exibir como fundo do site. A imagem de fundo enviada aqui sobreporá a imagem de fundo presente nos arquivos de predefinição do tema.';
// ... ... Setting: Background image position
$string['backgroundimagepositionsetting'] = 'Posição da imagem de fundo';
$string['backgroundimagepositionsetting_desc'] = 'Com esta configuração, você controla o posicionamento da imagem de fundo dentro da janela do navegador. O primeiro valor é a posição horizontal e o segundo valor é a posição vertical.';
// ... Section: Brand colors.
$string['brandcolorsheading'] = 'Cores da marca';
// ... ... Setting: Primary brand color.
$string['brandcolor'] = 'Cor primária da marca';
$string['brandcolor_desc'] = 'A cor primária da marca. É usada para fins de destaque e realce em todo o site e também serve como base para o cálculo de cores graduadas da marca. Além disso, é usada para links e botões, a menos que você defina cores distintas para links e botões nas configurações abaixo.';
// ... ... Setting: Use branded gray tones.
$string['brandedgraytones'] = 'Usar tons de cinza com a cor da marca';
$string['brandedgraytones_desc'] = 'Com esta configuração, os tons de cinza do Bootstrap usados em todo o tema são derivados da cor primária da marca em vez de cinzas neutros. Isso cria uma harmonia sutil de cores em todos os elementos cinzas da página. Observação: Esta configuração só tem efeito se uma cor primária da marca estiver configurada acima.';
// ... Section: Link colors.
$string['linkcolorsheading'] = 'Cores dos links';
// ... ... Setting: Link brand color.
$string['linkcolorsetting'] = 'Cor da marca para links';
$string['linkcolorsetting_desc'] = 'Com esta configuração, você pode definir uma cor de marca dedicada para links. Se esta configuração estiver vazia, a cor primária da marca do Boost Union será usada.';
// ... ... Setting: Button brand color.
$string['buttonbrandcolorsetting'] = 'Cor da marca para botões';
$string['buttonbrandcolorsetting_desc'] = 'Com esta configuração, você pode definir uma cor de marca dedicada para botões primários. Se esta configuração estiver vazia, a cor primária da marca do Boost Union será usada.';
// ... Section: Bootstrap colors.
$string['bootstrapcolorsheading'] = 'Cores do Bootstrap';
// ... ... Setting: Bootstrap color for 'Success'.
$string['bootstrapcolorsuccesssetting'] = 'Cor do Bootstrap para "Sucesso"';
$string['bootstrapcolorsuccesssetting_desc'] = 'A cor do Bootstrap para "Sucesso"';
// ... ... Setting: Bootstrap color for 'Info'.
$string['bootstrapcolorinfosetting'] = 'Cor do Bootstrap para "Informações"';
$string['bootstrapcolorinfosetting_desc'] = 'A cor do Bootstrap para "Informações"';
// ... ... Setting: Bootstrap color for 'Warning'.
$string['bootstrapcolorwarningsetting'] = 'Cor do Bootstrap para "Aviso"';
$string['bootstrapcolorwarningsetting_desc'] = 'A cor do Bootstrap para "Aviso"';
// ... ... Setting: Bootstrap color for 'Danger'.
$string['bootstrapcolordangersetting'] = 'Cor do Bootstrap para "Perigo"';
$string['bootstrapcolordangersetting_desc'] = 'A cor do Bootstrap para "Perigo"';
// ... Section: Navbar.
$string['navbarheading'] = 'Barra de navegação';
// ... Section: Maximal width of logo in navbar.
$string['maxlogowidth'] = 'Largura máxima do logotipo na barra de navegação';
$string['maxlogowidth_desc'] = 'Na barra de navegação, o logotipo compacto enviado é normalmente exibido com 100% de altura e largura proporcional. No entanto, se o logotipo for muito largo ou tiver outra proporção especial, você pode definir a largura máxima do logotipo na barra de navegação aqui. Você pode inserir valores baseados em pixels como 120px, mas também pode inserir um valor baseado em porcentagem como 10% ou um valor baseado em viewport como 5vw. Se você não inserir nenhum valor, o logotipo será exibido com a apresentação padrão.';
$string['maxsitenamewidth'] = 'Largura máxima do nome do site na barra de navegação';
$string['maxsitenamewidth_desc'] = 'Se você tem um nome de site muito longo e quer evitar que ele quebre o layout da barra de navegação (especialmente o botão de edição) em telas de largura média, você pode definir a largura máxima do nome do site na barra de navegação aqui. Se o nome do site exceder essa largura, ele será truncado com reticências (...). Você pode inserir valores baseados em pixels como 200px, mas também pode inserir um valor percentual como 20% ou um valor baseado em viewport como 15vw. Se você não inserir nenhum valor, o nome do site será exibido com sua largura total.';
// ... ... Setting: Navbar color.
$string['navbarcolorsetting'] = 'Cor da barra de navegação';
$string['navbarcolorsetting_desc'] = 'Com esta configuração, você pode alterar a cor da barra de navegação da barra clara padrão para uma escura ou colorida.';
$string['navbarcolorsetting_light'] = 'Barra de navegação clara com fonte escura (inalterada como apresentada pelo núcleo do Moodle)';
$string['navbarcolorsetting_dark'] = 'Barra de navegação escura com fonte clara';
$string['navbarcolorsetting_coloreddark'] = 'Barra de navegação colorida com fonte clara';
$string['navbarcolorsetting_coloredlight'] = 'Barra de navegação colorida com fonte escura';
// ... ... Setting: Navbar tint.
$string['navbartintsetting'] = 'Tonalidade da barra de navegação';
$string['navbartintsetting_desc'] = 'Com esta configuração, você pode definir a cor da barra de navegação colorida. Esta configuração só tem efeito se a cor da barra de navegação estiver definida como uma das opções de \'Barra de navegação colorida\' acima. Se nenhuma cor for definida aqui, a cor primária da marca será usada como fallback.';

// Settings: Activity branding tab.
$string['activitybrandingtab'] = 'Identidade visual das atividades';
// ... Section: Activity icon colors.
$string['activityiconcolorsheading'] = 'Cores dos ícones de atividades';
// ... ... Setting: Activity icon color for 'Administration'.
$string['activityiconcoloradministrationsetting'] = 'Cor do ícone de atividade para "Administração"';
$string['activityiconcoloradministrationsetting_desc'] = 'A cor do ícone de atividade para "Administração"';
// ... ... Setting: Activity icon color for 'Assessment'.
$string['activityiconcolorassessmentsetting'] = 'Cor do ícone de atividade para "Avaliação"';
$string['activityiconcolorassessmentsetting_desc'] = 'A cor do ícone de atividade para "Avaliação"';
// ... ... Setting: Activity icon color for 'Collaboration'.
$string['activityiconcolorcollaborationsetting'] = 'Cor do ícone de atividade para "Colaboração"';
$string['activityiconcolorcollaborationsetting_desc'] = 'A cor do ícone de atividade para "Colaboração"';
// ... ... Setting: Activity icon color for 'Communication'.
$string['activityiconcolorcommunicationsetting'] = 'Cor do ícone de atividade para "Comunicação"';
$string['activityiconcolorcommunicationsetting_desc'] = 'A cor do ícone de atividade para "Comunicação"';
// ... ... Setting: Activity icon color for 'Content'.
$string['activityiconcolorcontentsetting'] = 'Cor do ícone de atividade para "Conteúdo"';
$string['activityiconcolorcontentsetting_desc'] = 'A cor do ícone de atividade para "Conteúdo"';
// ... ... Setting: Activity icon color for 'Interactive content'.
$string['activityiconcolorinteractivecontentsetting'] = 'Cor do ícone de atividade para "Conteúdo interativo"';
$string['activityiconcolorinteractivecontentsetting_desc'] = 'A cor do ícone de atividade para "Conteúdo interativo"';
// ... ... Setting: Activity icon color for 'Interface'.
$string['activityiconcolorinterfacesetting'] = 'Cor do ícone de atividade para "Interface"';
$string['activityiconcolorinterfacesetting_desc'] = 'A cor do ícone de atividade para "Interface"';
// ... Section: Activity icon purposes.
$string['activitypurposeheading'] = 'Propósitos dos ícones de atividade';
$string['activitypurposeheading_desc'] = 'Com estas configurações, você pode sobrepor a cor de fundo do ícone da atividade que é definida pelo propósito da atividade (e que é um recurso embutido em cada plugin de atividade).';
$string['activitypurposeheadingpleasenote'] = 'Atenção: Na página de visão geral das atividades dentro de um curso, todas as atividades do tipo recurso como "livro" são combinadas sob a seção "recursos". Portanto, o propósito desses tipos de atividades individuais não pode / não precisa ser alterado nesta página. Você pode simplesmente alterar a cor do ícone de "recursos" com a configuração acima.';
$string['activitypurposeheadingtechnote'] = 'Nota técnica: Devido à maneira como o núcleo do Moodle implementa os propósitos de atividade e suas cores, os propósitos de atividade são sobrepostos apenas via CSS pelo Boost Union. Atualmente, todas as áreas do núcleo do Moodle que exibem ícones de atividade coloridos devem estar cobertas. Se você identificar qualquer área ou plugin de terceiros que continue exibindo as cores de propósito inalteradas, relate em {$a}.';
$string['activitypurposeadministration'] = 'Administração';
$string['activitypurposeassessment'] = 'Avaliação';
$string['activitypurposecollaboration'] = 'Colaboração';
$string['activitypurposecommunication'] = 'Comunicação';
$string['activitypurposecontent'] = 'Conteúdo';
$string['activitypurposeinteractivecontent'] = 'Conteúdo interativo';
$string['activitypurposeinterface'] = 'Interface';
$string['activitypurposeother'] = 'Outros';
// ... Section: Activity icons.
$string['modiconsheading'] = 'Ícones de atividades';
// ... ... Setting: Enable custom icons for activities and resources.
$string['modiconsenablesetting'] = 'Habilitar ícones personalizados para atividades e recursos';
$string['modiconsenablesetting_desc'] = 'Com esta configuração, você pode modificar os ícones de atividades e recursos usados pelo Moodle nas páginas de curso e no seletor de atividades.';
// ... ... Setting: Custom icon files.
$string['modiconsfiles'] = 'Arquivos de ícones personalizados';
$string['modiconsfiles_desc'] = 'Aqui você pode enviar ícones personalizados para todos ou apenas alguns dos módulos de atividade instalados nesta instância do Moodle.';
$string['modiconsfileshowto'] = 'Para enviar um ícone de atividade personalizado específico, comece criando uma pasta com o nome interno da atividade, por exemplo, <em>assign</em> para a atividade tarefa. Nessa pasta, envie o ícone como arquivo SVG chamado monologo.svg e, se possível, como arquivo PNG de fallback chamado monologo.png. Se você deseja personalizar os ícones coloridos que eram usados até o Moodle 3 e que ainda podem ser usados por plugins mais antigos, você também pode enviá-los como arquivos icon.svg e icon.png. No entanto, prefira ícones SVG monocromáticos sempre que possível para melhores resultados. Em seguida, salve a página de configurações. Assim que salvar a configuração com pelo menos um arquivo, uma lista de arquivos aparecerá abaixo ajudando a verificar se os ícones personalizados foram enviados corretamente.';
$string['modiconsfilestech'] = 'Nota técnica: Após salvar a configuração, a estrutura de pastas e os arquivos de ícones enviados serão copiados para a pasta pix_plugins/mod no diretório Moodledata. É onde o núcleo do Moodle procura ícones de atividades personalizados. Todos os arquivos de ícones que já existirem nesse local serão sobrescritos ao salvar esta configuração.';
// ... ... Information: Custom icons files list.
$string['modiconlistsetting'] = 'Lista de arquivos de ícones personalizados';
$string['modiconlistsetting_desc'] = 'Esta é a lista de arquivos de ícones personalizados que você enviou para a área de arquivos de ícones personalizados acima. Todos os arquivos de ícone válidos são listados aqui. Além disso, outros arquivos enviados que não sejam válidos também são mostrados como arquivos com erro.';
$string['modiconsuccess4x'] = 'Este ícone será usado para a atividade <em>{$a}</em> como ícone do Moodle 4.';
$string['modiconsuccess3x'] = 'Este ícone será usado para a atividade <em>{$a}</em> como ícone legado do Moodle 3.';
$string['modiconnamefail'] = 'Este arquivo foi enviado para a pasta correta da atividade <em>{$a}</em>, mas o nome do arquivo não é válido. Altere o nome do arquivo para <em>monologo.svg</em> / <em>monologo.png</em> (para ícones do Moodle 4) ou para <em>icon.svg</em> / <em>icon.png</em> (para ícones legados do Moodle 3).';
$string['modiconnotexist'] = 'Este arquivo foi enviado para um local inadequado, pois é impossível identificar uma atividade específica a partir do caminho do arquivo <em>{$a}</em>.';
$string['modiconactivity'] = 'Atividade';
$string['modiconactivityunknown'] = 'Desconhecido';
$string['modiconversion'] = 'Versão do ícone';
$string['modicongtmoodle4'] = 'Ícone do Moodle 4';
$string['modiconltmoodle311'] = 'Ícone legado do Moodle 3';

// Settings: Calendar branding tab.
$string['calendarbrandingtab'] = 'Identidade visual do calendário';
// Placeholders: Calendar event types.
$string['calendareventtypecategory'] = 'Categoria';
$string['calendareventtypecourse'] = 'Curso';
$string['calendareventtypegroup'] = 'Grupo';
$string['calendareventtypeother'] = 'Outro';
$string['calendareventtypesite'] = 'Site';
$string['calendareventtypeuser'] = 'Usuário';
// ... Section: Event types.
$string['calendareventcolorsheading'] = 'Tipo de evento do calendário: {$a}';
// ... ... Setting: Main color of the calendar event.
$string['calendareventcolormainsetting'] = 'Cor principal do tipo de evento do calendário "{$a}"';
$string['calendareventcolormainsetting_desc'] = 'A cor do tipo de evento do calendário "{$a}" que é usada como fundo nos blocos do calendário e nas visualizações de mês/dia.';
// ... ... Setting: Border color of the calendar event.
$string['calendareventcolorbordersetting'] = 'Cor da borda do tipo de evento do calendário "{$a}"';
$string['calendareventcolorbordersetting_desc'] = 'A cor do tipo de evento do calendário "{$a}" que é usada para bordas.';
// ... Section: General calendar branding.
$string['calendarbrandingheading'] = 'Identidade visual geral do calendário';
// ... ... Setting: Calendar icon colors.
$string['calendariconscolorsetting'] = 'Cores dos ícones do calendário';
$string['calendariconscolorsetting_desc'] = 'A cor de alguns ícones usados nas visualizações do calendário. A cor padrão é azul, mas isso pode contrastar com as cores de marca do calendário que você definir acima.';

// Settings: Login page tab.
$string['loginpagetab'] = 'Página de login';
// ... Section: Login page arrangement.
$string['loginarrangementheading'] = 'Disposição da página de login';
// ... ... Setting: Login page arrangement.
$string['loginarrangementsetting'] = 'Disposição da página de login';
$string['loginarrangementsetting_desc'] = 'Com esta configuração, você controla como a página de login é organizada como um todo. Por padrão, a página de login é disposta em tela dividida (split screen) onde o container de login fica de um lado e a imagem de fundo do outro, conforme apresentado pelo Moodle a partir da versão 5.2. Como alternativa, você também pode escolher a disposição legada, onde o container de login é exibido sobreposto à imagem de fundo, como o Moodle apresentava até a versão 5.1 e que é mantida como opção no Boost Union. Observe que a disposição legada é apenas replicada no Boost Union e não reutiliza código 100% idêntico ao do Moodle 5.1.';
$string['loginarrangementsetting_sidebyside'] = 'Lado a lado (Tela dividida / Split screen)';
$string['loginarrangementsetting_legacy'] = 'Legado (Container de login sobreposto à imagem de fundo)';
// ... ... Setting: Login container position.
// These strings do not fully match the setting name as the setting was renamend during its lifetime, but the string IDs were keps to ease the life of the translators.
$string['loginformpositionsetting'] = 'Posição do container de login';
$string['loginformpositionsetting_desc'] = 'Com esta configuração, você pode otimizar o container de login para se adaptar a uma variedade maior de imagens de fundo. Por padrão, o container de login é exibido centralizado na página de login. Alternativamente, você pode movê-lo para a esquerda ou para a direita da página para permitir que outras partes da imagem de fundo fiquem visíveis. Naturalmente, você também pode alterar esta configuração se nenhuma imagem de fundo for enviada.';
$string['loginformpositionsetting_center'] = 'Centralizado';
$string['loginformpositionsetting_left'] = 'Alinhado à esquerda';
$string['loginformpositionsetting_right'] = 'Alinhado à direita';
$string['loginformpositionsetting_semileft'] = 'Semi-alinhado à esquerda';
$string['loginformpositionsetting_semiright'] = 'Semi-alinhado à direita';
// ... ... Setting: Login container transparency.
// These strings do not fully match the setting name as the setting was renamend during its lifetime, but the string IDs were keps to ease the life of the translators.
$string['loginformtransparencysetting'] = 'Transparência do container de login';
$string['loginformtransparencysetting_desc'] = 'Com esta configuração, você pode tornar o container de login ligeiramente transparente para deixar a imagem de fundo aparecer ainda mais.';
// ... ... Setting: Login container width.
$string['logincontainerwidthsetting'] = 'Largura do container de login';
$string['logincontainerwidthsetting_desc'] = 'Com esta configuração, você pode sobrepor a largura fixa do container de login do Moodle de 500px. Por padrão, o Moodle usa uma largura de 500px em telas médias e maiores. Você pode inserir outros valores baseados em pixels como 600px, mas também pode inserir um valor percentual como 90% ou um valor baseado na largura da viewport como 50vw.';
$string['logincontainerwidthsetting_note'] = 'Atenção: Se você usar o layout de formulário de login em abas, o container de login pode se tornar mais largo do que a largura definida se você tiver muitos provedores de login ativados ou se tiver textos longos nas abas de login. Nesse caso, o container de login tentará se expandir horizontalmente para acomodar todas as abas dos provedores de login lado a lado.';
// ... Section: Login page background images.
$string['loginbackgroundimagesheading'] = 'Imagens de fundo da página de login';
// ... ... Setting: Login page background image.
$string['loginbackgroundimage'] = 'Imagens de fundo da página de login';
$string['loginbackgroundimage_desc'] = 'As imagens a serem exibidas como fundo da página de login. Uma dessas imagens será escolhida aleatoriamente e exibida quando o usuário visitar a página de login. Certifique-se de não usar caracteres não ASCII no nome do arquivo se desejar exibir texto para as imagens de fundo do login.';
$string['loginbackgroundimage_note'] = 'Se nenhuma imagem for enviada aqui, a imagem padrão do núcleo do Moodle será usada.';
// ... ... Setting: Login page background image position.
$string['loginbackgroundimagepositionsetting'] = 'Posição da imagem de fundo da página de login';
$string['loginbackgroundimagepositionsetting_desc'] = 'Com esta configuração, você controla o posicionamento da imagem de fundo da página de login dentro da janela do navegador. O primeiro valor é a posição horizontal e o segundo valor é a posição vertical.';
// ... ... Setting: Login page background image text.
$string['loginbackgroundimagetextsetting'] = 'Exibir texto para imagens de fundo do login';
$string['loginbackgroundimagetextsetting_desc'] = 'Com esta configuração opcional, você pode adicionar texto, por exemplo, um aviso de direitos autorais às suas imagens de fundo enviadas. Este texto aparecerá sobre o rodapé da página de login. No entanto, por motivos de espaço na tela, ele é exibido apenas em telas maiores.<br/>
Cada linha consiste no identificador do arquivo (o nome do arquivo), no texto que deve ser exibido e na cor do texto, separados por uma barra vertical (|). Cada declaração precisa ser escrita em uma nova linha.<br/>
Por exemplo:<br/>
background-image-1.jpg|Copyright: CC0|dark<br/>
Como cor do texto, você pode usar os valores "dark" ou "light".<br />
Você pode declarar textos para quantas imagens de fundo enviadas desejar. Os textos serão adicionados apenas às imagens cujo nome de arquivo corresponda ao identificador declarado nesta configuração.';
// ... Section: Login page branding.
$string['loginbrandingheading'] = 'Identidade visual da página de login';
// ... ... Setting: Login page brand.
$string['loginpagebranding'] = 'Identidade visual da página de login';
$string['loginpagebranding_desc'] = 'Com esta configuração, você pode controlar quais elementos de identidade visual são exibidos na página de login. Dependendo da sua escolha, o logotipo (se enviado), o título do site e/ou um slogan do site serão exibidos.';
$string['loginpagebrand_logoheadingtagline'] = 'Logotipo (se enviado) + título + slogan';
$string['loginpagebrand_logoheading'] = 'Logotipo (se enviado) + título';
$string['loginpagebrand_logotagline'] = 'Logotipo (se enviado) + slogan';
$string['loginpagebrand_headingtagline'] = 'Título + slogan';
$string['loginpagebrand_heading'] = 'Título';
$string['loginpagebrand_tagline'] = 'Slogan';
// ... ... Setting: Login page heading.
$string['loginpageheadingsetting'] = 'Título da página de login';
$string['loginpageheadingsetting_desc'] = 'Com esta configuração, você pode controlar qual texto é exibido como o título principal na página de login.';
$string['loginpageheadingsetting_options'] = 'Por um lado, você pode escolher entre várias variações da apresentação do nome do site. Por outro lado, você pode escolher uma mensagem de saudação simples. A opção \'Bem-vindo! / Bem-vindo de volta!\' tenta detectar se o usuário é um visitante recorrente e apresenta a saudação correspondente adequadamente.';
// ... ... Setting: Login page tagline text.
$string['loginpagetaglinesetting'] = 'Slogan da página de login';
$string['loginpagetaglinesetting_desc'] = 'Com esta configuração, você pode controlar qual texto é exibido como o slogan na página de login.';
// ... ... Options for login page heading and tagline settings.
$string['loginpagelabel_welcome'] = 'Bem-vindo!';
$string['loginpagelabel_welcomeback'] = 'Bem-vindo de volta!';
$string['loginpagelabel_welcometo'] = 'Bem-vindo ao {$a}';
// ... ... Setting: Login logo max width.
$string['loginlogomaxwidthsetting'] = 'Largura máxima do logotipo no login';
$string['loginlogomaxwidthsetting_desc'] = 'Com esta configuração, você pode restringir a largura máxima do logotipo na página de login. Você pode inserir valores baseados em pixels como 120px, mas também pode inserir um valor baseado em porcentagem como 10%. Se você não inserir nenhum valor, o logotipo será dimensionado proporcionalmente.';
// ... ... Setting: Login logo max height.
$string['loginlogomaxheightsetting'] = 'Altura máxima do logotipo no login';
$string['loginlogomaxheightsetting_desc'] = 'Com esta configuração, você pode restringir a altura máxima do logotipo na página de login. Você pode inserir valores baseados em pixels como 120px, mas também pode inserir um valor baseado em porcentagem como 10%. Se você não inserir nenhum valor, o logotipo será dimensionado proporcionalmente.';
// ... ... Setting: Login logo alignment.
$string['loginlogoalignmentsetting'] = 'Alinhamento do logotipo no login';
$string['loginlogoalignmentsetting_desc'] = 'Com esta configuração, você pode controlar o alinhamento horizontal do logotipo na página de login.';
// ... ... Setting: Login logo margin bottom.
$string['loginlogomarginbottomsetting'] = 'Margem inferior do logotipo no login';
$string['loginlogomarginbottomsetting_desc'] = 'Com esta configuração, você pode controlar a margem inferior do logotipo na página de login adicionando uma classe de espaçamento do Bootstrap (mb-0 a mb-5) ao container do logotipo. Isso ajudará você a otimizar o espaço em branco vertical ao redor do seu logotipo.';
// ... Section: Login form layout.
$string['loginlayoutheading'] = 'Layout do formulário de login';
// ... ... Setting: Login form layout.
$string['loginlayoutsetting'] = 'Layout do formulário de login';
$string['loginlayoutsetting_desc'] = 'Com esta configuração, você controla como os provedores de autenticação são exibidos na página de login. Você pode escolher entre um layout vertical (todos os provedores exibidos um abaixo do outro), um layout em abas (provedores exibidos em abas lado a lado) ou um layout em acordeão (provedores exibidos um abaixo do outro, porém recolhidos por padrão e expansíveis ao clicar nos textos introdutórios).';
$string['loginlayoutvertical'] = 'Vertical (um abaixo do outro)';
$string['loginlayouttabs'] = 'Abas (lado a lado)';
$string['loginlayoutaccordion'] = 'Acordeão (recolhido, expansível)';
// ... ... Setting: Enhanced tabs layout behaviour.
$string['loginenhancedtabslayoutsetting'] = 'Comportamento aprimorado do layout em abas';
$string['loginenhancedtabslayoutsetting_desc'] = 'O layout em abas geralmente respeita a largura configurada do container de login, conforme descrito na configuração de largura do container de login. E o container de login do layout em abas é exibido verticalmente centralizado como os outros layouts de formulário de login. No entanto, podem existir configurações em que isso não seja suficiente. Talvez a altura dos painéis de abas específicos difira muito, fazendo com que as abas saltem verticalmente quando a aba ativa for alterada. Ou talvez rótulos de abas muito longos ampliem a largura do container de login, mas os textos de instruções de login com várias linhas não se adaptem de acordo. Estes são casos extremos que não podem ser resolvidos de forma limpa apenas com CSS e, para esses casos, você pode adicionar um módulo JavaScript que, após o carregamento da página de login, tenta garantir que todo o conteúdo de login continue sendo apresentado e posicionado o mais adequadamente possível.';
// ... Section: Login instructions.
$string['logininstructionsheading'] = 'Instruções de login';
$string['logininstructionsabove'] = 'Instruções acima da lista de provedores de login';
$string['logininstructionsabove_desc'] = 'Com esta configuração, você pode adicionar instruções que serão exibidas acima da lista de provedores de login na página de login. Este é um bom local para adicionar informações gerais aplicáveis a todos os métodos de login.';
$string['logininstructionsbelow'] = 'Instruções abaixo da lista de provedores de login';
$string['logininstructionsbelow_desc'] = 'Com esta configuração, você pode adicionar instruções que serão exibidas abaixo da lista de provedores de login na página de login. Este é um bom local para adicionar informações adicionais ou contatos de suporte aplicáveis a todos os métodos de login.';
$string['logininstructionssideupper'] = 'Instruções no painel lateral (parte superior)';
$string['logininstructionssideupper_desc'] = 'Com esta configuração, você pode adicionar instruções que serão exibidas no painel lateral esquerdo da página de login. Em telas pequenas, onde o painel lateral fica oculto, as instruções são exibidas acima do formulário de login. Lá, elas serão apresentadas abaixo e em uma fonte menor do que o conteúdo de \'Instruções acima da lista de provedores de login\'.';
$string['logininstructionssidelower'] = 'Instruções no painel lateral (parte inferior)';
$string['logininstructionssidelower_desc'] = 'Com esta configuração, você pode adicionar instruções que serão exibidas no painel lateral esquerdo da página de login. Em telas pequenas, onde o painel lateral fica oculto, as instruções são exibidas abaixo do formulário de login. Lá, elas serão apresentadas abaixo e em uma fonte menor do que o conteúdo de \'Instruções abaixo da lista de provedores de login\'.';
// ... Section: Login order.
$string['loginorderheading'] = 'Ordem dos métodos de login';
$string['loginorderheading_desc'] = 'Com estas configurações, você controla a ordem dos provedores de login no formulário de login. A ordem apresentada será definida do menor para o maior número ordinal, ignorando todos os provedores e elementos do formulário de login que estejam desativados no Boost Union.';
// ... ... Settings: Login order.
$string['loginorderlocalsetting'] = 'Login local';
$string['loginorderidpsetting'] = 'Login por provedor de identidade (IDP)';
$string['loginorderfirsttimesignupsetting'] = 'Autocadastro';
$string['loginorderguestsetting'] = 'Acesso como visitante';
// ... ... Setting: Primary login provider.
$string['primaryloginsetting'] = 'Provedor de login principal';
$string['primaryloginsetting_desc'] = 'Com esta configuração, você pode especificar qual provedor de login deve vir aberto por padrão ao carregar a página. Esta configuração se aplica apenas aos layouts em abas e acordeão. Se definido como "Nenhum", no layout em abas o primeiro provedor de login (com base nas configurações de ordem de login) será aberto por padrão. E no layout em acordeão, nenhum provedor de login será aberto por padrão.';
// ... Section: Login provider: Local.
$string['loginproviderlocalheading'] = 'Provedor de login: Local';
// ... ... Setting: Local login.
$string['loginlocalloginenablesetting'] = 'Login local';
$string['loginlocalloginenablesetting_desc'] = 'Com esta configuração, você controla se o provedor de login local é exibido na página de login ou não. Por padrão, o provedor de login local é exibido e os usuários podem fazer login no site normalmente. Se você desativar esta configuração, o provedor de login local ficará oculto. Isso permite fornecer apenas botões de login para provedores externos de identidade como OAuth2 ou OIDC.';
$string['loginlocalloginenablesetting_core'] = 'Interação com as configurações do núcleo do Moodle: O Boost Union não processa a configuração \'{$a->settingname}\' de <a href="{$a->url}">configuração de autenticação do núcleo do Moodle</a>. Esta configuração aqui é o único local para desativar ou ativar o provedor de login local no Boost Union.';
$string['loginlocalloginenablesetting_note'] = 'Atenção: Assim que você oculta o provedor de login local, corre o risco de que os administradores não consigam mais fazer login com uma conta local se houver algum problema com o provedor externo de identidade. O mesmo acontece se nenhum outro método de autenticação além da autenticação manual estiver ativado.<br />Para permitir logins locais de qualquer maneira nesses casos, a <a href="{$a->url}">página de login local de emergência (entrada lateral)</a> (veja detalhes abaixo) é ativada automaticamente. Adicione esta URL aos seus favoritos como sua própria rede de segurança.';
$string['loginlocalloginformhead'] = 'Login local';
$string['loginlocalloginlocalnotdisabled'] = 'Não há necessidade de fazer login nesta página de entrada lateral de emergência. Por favor, use a <a href="{$a->url}">página de login padrão</a> para autenticar-se.';
// ... ... Setting: Local login intro.
$string['loginlocalshowintrosetting'] = 'Introdução do login local';
$string['loginlocalshowintrosetting_desc'] = 'Com esta configuração, você controla se uma introdução é exibida acima do formulário de login local ou não. Por padrão, a introdução não é exibida. Mas se você ativá-la, esta introdução pode ajudar os usuários a entenderem quais credenciais usar no formulário de login local, especialmente se você fornecer mais de um provedor de login ou se tiver alterado a ordem dos provedores.';
$string['loginlocalintro'] = 'Entrar com sua conta Moodle';
// ... ... Setting: Local login intro text.
$string['loginlocalintrotextsetting'] = 'Texto de introdução do login local';
$string['loginlocalintrotextsetting_desc'] = 'Com esta configuração, você pode sobrepor o texto de introdução padrão <em>\'{$a}\'</em> com um texto personalizado. Deixe este campo vazio para usar o texto padrão.';
// ... ... Setting: Local login tab label.
$string['loginlocalloginlabelsetting'] = 'Rótulo do login local';
$string['loginlocalloginlabelsetting_desc'] = 'Com esta configuração, você pode personalizar o rótulo do login local a ser usado nos layouts em abas e acordeão.';
$string['loginlocalloginlabelsetting_default'] = 'Conta Moodle';
// ... ... Setting: Local login instruction.
$string['loginlocalshowinstruction'] = 'Instruções do login local';
$string['loginlocalshowinstruction_desc'] = 'Com esta configuração, você pode ativar instruções para o provedor de login local.';
$string['loginlocalinstructioncontent'] = 'Conteúdo das instruções do login local';
$string['loginlocalinstructioncontent_desc'] = 'Com esta configuração, você pode especificar instruções personalizadas para o provedor de login local. Isso permite fornecer aos usuários informações adicionais sobre como fazer login localmente.';
$string['loginlocalinstructionposition'] = 'Posição das instruções do login local';
$string['loginlocalinstructionposition_desc'] = 'Com esta configuração, você pode especificar onde as instruções de login local devem ser exibidas em relação ao formulário de login.';
// ... ... Setting: Local login button color.
$string['loginlocalbuttoncolorsetting'] = 'Cor do botão de login local';
$string['loginlocalbuttoncolorsetting_desc'] = 'Com esta configuração, você pode controlar o estilo de cor Bootstrap do botão de login local.';
// ... ... Setting: Local login button size.
$string['loginlocalbuttonsizesetting'] = 'Tamanho do botão de login local';
$string['loginlocalbuttonsizesetting_desc'] = 'Com esta configuração, você pode controlar o tamanho Bootstrap do botão de login local.';
// ... ... Setting: Local login divider type.
$string['loginlocaldividertypesetting'] = 'Tipo de divisor do login local';
$string['loginlocaldividertypesetting_desc'] = 'Com esta configuração, você pode controlar qual divisor é exibido antes do método de login local no layout vertical.';
$string['logindividertypefirstmethodnote'] = 'Observação: Os divisores são exibidos apenas no layout vertical e nenhum divisor é exibido para o primeiro método de login na ordem configurada, independentemente desta configuração.';
// ... Section: Login provider: IDP.
$string['loginprovideridpheading'] = 'Provedor de login: Provedor de Identidade (IDP)';
// ... ... Setting: IDP login.
$string['loginidploginenablesetting'] = 'Login por IDP';
$string['loginidploginenablesetting_desc'] = 'Com esta configuração, você controla se os botões de provedores externos de identidade (como OAuth2 ou OIDC) são exibidos na página de login ou não. Por padrão, eles são exibidos se houver provedores configurados e ativados. Se você desativar esta configuração, os botões de IDP ficarão ocultos.';
$string['loginidploginenablesetting_core'] = 'Interação com as configurações do núcleo do Moodle: Provedores de identidade como OAuth2 são gerenciados na <a href="{$a->url}">página de serviços OAuth 2</a>.';
// ... ... Setting: IDP login intro.
$string['loginidpshowintrosetting'] = 'Introdução do login por IDP';
$string['loginidpshowintrosetting_desc'] = 'Com esta configuração, você controla se uma introdução é exibida acima dos botões de IDP ou não.';
$string['loginidpintro'] = 'Ou conecte-se usando sua organização';
// ... ... Setting: IDP login intro text.
$string['loginidpintrotextsetting'] = 'Texto de introdução do login por IDP';
$string['loginidpintrotextsetting_desc'] = 'Com esta configuração, você pode sobrepor o texto de introdução padrão <em>\'{$a}\'</em> com um texto personalizado. Deixe este campo vazio para usar o texto padrão.';
// ... ... Setting: IDP login tab label.
$string['loginidploginlabelsetting'] = 'Rótulo do login por IDP';
$string['loginidploginlabelsetting_desc'] = 'Com esta configuração, você pode personalizar o rótulo do login por IDP a ser usado nos layouts em abas e acordeão.';
$string['loginidploginlabelsetting_default'] = 'Login institucional';
// ... ... Setting: IDP login instruction.
$string['loginidpshowinstruction'] = 'Instruções do login por IDP';
$string['loginidpshowinstruction_desc'] = 'Com esta configuração, você pode ativar instruções para os provedores de login por IDP.';
$string['loginidpinstructioncontent'] = 'Conteúdo das instruções do login por IDP';
$string['loginidpinstructioncontent_desc'] = 'Com esta configuração, você pode especificar instruções personalizadas para o provedor de IDP. Isso permite fornecer aos usuários informações adicionais sobre como fazer login através de provedores de identidade.';
$string['loginidpinstructionposition'] = 'Posição das instruções do login por IDP';
$string['loginidpinstructionposition_desc'] = 'Com esta configuração, você pode especificar onde as instruções de login por IDP devem ser exibidas em relação aos botões de login.';
// ... ... Setting: IDP login button color.
$string['loginidpbuttoncolorsetting'] = 'Cor dos botões de IDP';
$string['loginidpbuttoncolorsetting_desc'] = 'Com esta configuração, você pode controlar o estilo de cor Bootstrap dos botões de login por IDP.';
// ... ... Setting: IDP login button size.
$string['loginidpbuttonsizesetting'] = 'Tamanho dos botões de IDP';
$string['loginidpbuttonsizesetting_desc'] = 'Com esta configuração, você pode controlar o tamanho Bootstrap dos botões de login por IDP.';
// ... ... Setting: IDP login divider type.
$string['loginidpdividertypesetting'] = 'Tipo de divisor do login por IDP';
$string['loginidpdividertypesetting_desc'] = 'Com esta configuração, você pode controlar qual divisor é exibido antes do método de login por IDP no layout vertical.';
// ... Section: Login provider: IDP (Expert settings).
$string['loginprovideridpexpertheading'] = 'Provedor de login: IDP (Configurações avançadas)';
// ... ... Setting: Split per identity provider.
$string['loginidpsplitsetting'] = 'Dividir por provedor de identidade';
$string['loginidpsplitsetting_desc'] = 'Se ativado, cada opção de login por provedor de identidade aparece em sua própria aba, painel de acordeão ou seção. Nos layouts de abas e acordeão, o nome do provedor é usado como rótulo. O texto de introdução e as configurações de visibilidade do IDP ainda se aplicam dentro de cada painel ou bloco. Se desativado, todos os provedores de identidade permanecem em uma única aba, painel ou seção vertical.';
// ... ... Setting: Use internal Shibboleth WAYF.
$string['loginshibbolethinternalwayfsetting'] = 'Usar WAYF interno do Shibboleth';
$string['loginshibbolethinternalwayfsetting_desc'] = 'Com esta configuração, você pode substituir o botão de login do Shibboleth por um formulário interno WAYF (Where Are You From / De onde você é). Isso permite fornecer uma experiência de login contínua para usuários do Shibboleth sem forçá-los a sair da página de login.<br />Se definido como "Sim (baseado na configuração do \'auth_shibboleth\')", o botão de login do Shibboleth é substituído pelo mesmo seletor de organização (IdP) usado na <a href="{$a->loginurl}">página de login interna do plugin de autenticação Shibboleth</a>. A lista de organizações vem da <a href="{$a->settingsurl}">configuração de \'Provedores de identidade\' do plugin Shibboleth</a>. Se essa lista estiver vazia ou a autenticação Shibboleth não estiver ativada, esta configuração não terá efeito e os botões de IDP serão mostrados normalmente.<br />Se definido como "Sim (baseado em código JavaScript incorporado)", o código WAYF pode ser configurado manualmente na configuração \'Código JavaScript WAYF incorporado\'. Consulte a descrição dessa configuração para obter detalhes. Observe que o código JavaScript incorporado precisa ser capaz de disparar o processo de login na página redirecionando o usuário para a URL correta com os parâmetros adequados quando um IdP for selecionado. Esta configuração é voltada especialmente para instâncias do Moodle conectadas ao <a href="https://help.switch.ch/aai/guides/discovery/embedded-wayf/">SWITCH AAI</a>, onde esse código JavaScript é fornecido oficialmente.';
$string['loginshibbolethinternalwayfsettingconfig'] = 'Sim (baseado na configuração do \'auth_shibboleth\')';
$string['loginshibbolethinternalwayfsettingcode'] = 'Sim (baseado em código JavaScript incorporado)';
// ... ... Setting: Internal WAYF JavaScript code.
$string['internalshibbolethwayfcodesetting'] = 'Código JavaScript WAYF interno';
$string['internalshibbolethwayfcodesetting_desc'] = 'Com esta configuração, você pode incorporar código JavaScript personalizado que renderiza um elemento WAYF diretamente na página de login, independentemente da configuração de \'auth_shibboleth\'. Observe que você precisa fornecer o código JavaScript completo, incluindo os elementos HTML e manipuladores de eventos necessários para a funcionalidade WAYF. O código será sanitizado para remover scripts maliciosos durante a exibição, mas fora isso será exibido exatamente como informado. Esta configuração só tem efeito se a opção "Sim (baseado em código JavaScript incorporado)" estiver selecionada na configuração "Usar WAYF interno do Shibboleth" acima.';
$string['internalshibbolethwayfcodesetting_providers'] = 'Esta configuração é voltada especialmente para instâncias do Moodle conectadas ao <a href="https://help.switch.ch/aai/guides/discovery/embedded-wayf/">SWITCH AAI</a>, onde tal <a href="https://rr.aai.switch.ch/gen_embedding_code.php">código JavaScript é fornecido oficialmente</a>. No entanto, você também pode usar esta configuração para incorporar código JavaScript personalizado para outros provedores de identidade se desejar criar sua própria solução WAYF interna.';
// ... Section: Login provider: Self registration.
$string['loginproviderselfregistrationheading'] = 'Provedor de login: Autocadastro';
// ... ... Setting: Self registration.
$string['loginselfregistrationenablesetting'] = 'Autocadastro';
$string['loginselfregistrationenablesetting_desc'] = 'Com esta configuração, você controla se o botão de autocadastro e o link de inscrição são exibidos na página de login ou não. Por padrão, o autocadastro é exibido se estiver ativado no núcleo do Moodle. Se você desativar esta configuração, o autocadastro ficará oculto, independentemente da configuração central de cadastro.';
$string['loginselfregistrationenablesetting_core'] = 'Interação com as configurações do núcleo do Moodle: O autocadastro é controlado pela configuração \'{$a->settingname}\', que você pode gerenciar na <a href="{$a->url}">página de configurações de autenticação do núcleo do Moodle</a>.';
// ... ... Setting: Self registration intro.
$string['loginselfregistrationshowintrosetting'] = 'Introdução do autocadastro';
$string['loginselfregistrationshowintrosetting_desc'] = 'Com esta configuração, você controla se uma introdução é exibida acima da seção de autocadastro ou não. Por padrão, a introdução não é exibida. Mas se você ativá-la, essa introdução pode ajudar os usuários a entenderem do que se trata o autocadastro.';
$string['loginselfregistrationintro'] = 'Ainda não tem uma conta?';
// ... ... Setting: Self registration intro text.
$string['loginselfregistrationintrotextsetting'] = 'Texto de introdução do autocadastro';
$string['loginselfregistrationintrotextsetting_desc'] = 'Com esta configuração, você pode sobrepor o texto de introdução padrão <em>\'{$a}\'</em> com um texto personalizado. Deixe este campo vazio para usar o texto padrão.';
// ... ... Setting: Self registration tab label.
$string['loginselfregistrationloginlabelsetting'] = 'Rótulo do autocadastro';
$string['loginselfregistrationloginlabelsetting_desc'] = 'Com esta configuração, você pode personalizar o rótulo do autocadastro a ser usado nos layouts em abas e acordeão.';
$string['loginselfregistrationloginlabelsetting_default'] = 'Autocadastro';
// ... ... Setting: Self registration login instruction.
$string['loginselfregistrationshowinstruction'] = 'Instruções do autocadastro';
$string['loginselfregistrationshowinstruction_desc'] = 'Com esta configuração, você pode ativar instruções para o provedor de autocadastro.';
$string['loginselfregistrationinstructioncontent'] = 'Conteúdo das instruções do autocadastro';
$string['loginselfregistrationinstructioncontent_desc'] = 'Com esta configuração, você pode especificar instruções personalizadas para o provedor de autocadastro. Isso permite fornecer aos usuários informações adicionais sobre como criar uma nova conta.';
$string['loginselfregistrationinstructionposition'] = 'Posição das instruções do autocadastro';
$string['loginselfregistrationinstructionposition_desc'] = 'Com esta configuração, você pode especificar onde as instruções de autocadastro devem ser exibidas em relação ao botão de cadastro.';
// ... ... Setting: Self registration button color.
$string['loginselfregistrationbuttoncolorsetting'] = 'Cor do botão de autocadastro';
$string['loginselfregistrationbuttoncolorsetting_desc'] = 'Com esta configuração, você pode controlar o estilo de cor Bootstrap do botão de autocadastro.';
// ... ... Setting: Self registration button size.
$string['loginselfregistrationbuttonsizesetting'] = 'Tamanho do botão de autocadastro';
$string['loginselfregistrationbuttonsizesetting_desc'] = 'Com esta configuração, você pode controlar o tamanho Bootstrap do botão de autocadastro.';
// ... ... Setting: Self registration divider type.
$string['loginfirsttimesignupdividertypesetting'] = 'Tipo de divisor do autocadastro';
$string['loginfirsttimesignupdividertypesetting_desc'] = 'Com esta configuração, você pode controlar qual divisor é exibido antes do método de autocadastro no layout vertical.';
// ... Section: Login provider: Guest.
$string['loginproviderguestheading'] = 'Provedor de login: Convidado';
// ... ... Setting: Guest login.
$string['loginguestloginenablesetting'] = 'Acesso como visitante';
$string['loginguestloginenablesetting_desc'] = 'Com esta configuração, você controla se o botão de login como visitante é exibido na página de login ou não. Por padrão, o botão de visitante é exibido se o acesso como visitante estiver ativado no núcleo do Moodle. Se você desativar esta configuração, o botão de visitante ficará oculto, independentemente da configuração central.';
$string['loginguestloginenablesetting_core'] = 'Interação com as configurações do núcleo do Moodle: O acesso como visitante é controlado pela configuração \'{$a->settingname}\', que você pode gerenciar na <a href="{$a->url}">página de configurações de autenticação do núcleo do Moodle</a>.';
// ... ... Setting: Guest login intro.
$string['loginguestshowintrosetting'] = 'Introdução do acesso como visitante';
$string['loginguestshowintrosetting_desc'] = 'Com esta configuração, você controla se uma introdução é exibida acima do botão de login como visitante ou não. Por padrão, a introdução não é exibida. Mas se você ativá-la, essa introdução pode ajudar os usuários a entenderem do que se trata o acesso como visitante.';
$string['loginguestintro'] = 'Deseja dar uma olhada rápida?';
// ... ... Setting: Guest login intro text.
$string['loginguestintrotextsetting'] = 'Texto de introdução do acesso como visitante';
$string['loginguestintrotextsetting_desc'] = 'Com esta configuração, você pode sobrepor o texto de introdução padrão <em>\'{$a}\'</em> com um texto personalizado. Deixe este campo vazio para usar o texto padrão.';
// ... ... Setting: Guest login tab label.
$string['loginguestloginlabelsetting'] = 'Rótulo do acesso como visitante';
$string['loginguestloginlabelsetting_desc'] = 'Com esta configuração, você pode personalizar o rótulo do login como visitante a ser usado nos layouts em abas e acordeão.';
$string['loginguestloginlabelsetting_default'] = 'Acesso como visitante';
// ... ... Setting: Guest login instruction.
$string['loginguestshowinstruction'] = 'Instruções do acesso como visitante';
$string['loginguestshowinstruction_desc'] = 'Com esta configuração, você pode ativar instruções para o provedor de login como visitante.';
$string['loginguestinstructioncontent'] = 'Conteúdo das instruções do acesso como visitante';
$string['loginguestinstructioncontent_desc'] = 'Com esta configuração, você pode especificar instruções personalizadas para o provedor de login como visitante. Isso permite fornecer aos usuários informações adicionais sobre o acesso para convidados.';
$string['loginguestinstructionposition'] = 'Posição das instruções do acesso como visitante';
$string['loginguestinstructionposition_desc'] = 'Com esta configuração, você pode especificar onde as instruções de acesso como visitante devem ser exibidas em relação ao botão de login.';
// ... ... Setting: Guest login button color.
$string['loginguestbuttoncolorsetting'] = 'Cor do botão de acesso como visitante';
$string['loginguestbuttoncolorsetting_desc'] = 'Com esta configuração, você pode controlar o estilo de cor Bootstrap do botão de login como visitante.';
// ... ... Setting: Guest login button size.
$string['loginguestbuttonsizesetting'] = 'Tamanho do botão de acesso como visitante';
$string['loginguestbuttonsizesetting_desc'] = 'Com esta configuração, você pode controlar o tamanho Bootstrap do botão de login como visitante.';
// ... ... Setting: Guest login divider type.
$string['loginguestdividertypesetting'] = 'Tipo de divisor do acesso como visitante';
$string['loginguestdividertypesetting_desc'] = 'Com esta configuração, você pode controlar qual divisor é exibido antes do método de login como visitante no layout vertical.';
// ... Section: Side entrance login.
$string['sideentranceloginheading'] = 'Login de entrada lateral (emergência)';
// ... ... Setting: Endable side entrance login.
$string['sideentranceloginenablesetting'] = 'Habilitar login de entrada lateral';
$string['sideentranceloginenablesetting_desc'] = 'Com esta configuração, você pode ativar uma <a href="{$a->url}">página de login local de entrada lateral</a>. Ela é ativada automaticamente se você desativar o formulário de login local (veja acima), mas você também pode mantê-la ativada constantemente para permitir que usuários locais ignorem a página principal de login e o processo SSO, o que é particularmente útil em configurações de SSO. Na página de login local de entrada lateral, todas as medidas de segurança de login do Moodle também se aplicam, naturalmente.';

// Settings: Dashboard / My courses tab.
$string['dashboardtab'] = 'Painel / Meus cursos';
// ... Section: Course overview block.
$string['courseoverviewheading'] = 'Bloco de resumo dos cursos';
// ... ... Setting: Show course images.
$string['courseoverviewshowcourseimagessetting'] = 'Exibir imagens dos cursos';
$string['courseoverviewshowcourseimagessetting_desc'] = 'Com esta configuração, você pode controlar se a imagem do curso fica visível dentro do bloco de resumo dos cursos ou não. É possível escolher uma configuração diferente para a visualização em Cartão, visualização em Resumo e visualização em Lista.';
// ... ... Setting: Show course completion progress.
$string['courseoverviewshowprogresssetting'] = 'Exibir progresso de conclusão do curso';
$string['courseoverviewshowprogresssetting_desc'] = 'Com esta configuração, você pode controlar se o progresso de conclusão do curso fica visível dentro do bloco de resumo dos cursos ou não.';
// ... Section: Course overview images.
$string['courseoverviewimageheading'] = 'Imagens do resumo dos cursos';
// ... ... Setting: Course overview image source.
$string['courseoverviewimagesourcesetting'] = 'Fonte da imagem do resumo dos cursos';
$string['courseoverviewimagesourcesetting_desc'] = 'Com esta configuração, você controla a origem da imagem exibida no bloco de resumo dos cursos, nas páginas de índice de categorias e na lista de cursos da página inicial do site. A fonte principal desta imagem é a imagem do curso enviada nas configurações do curso específico. Se esta imagem não estiver disponível, você pode escolher se deseja mostrar um padrão geométrico gerado ou uma imagem de fallback do resumo dos cursos.<br />Observação: Se você usar o padrão geométrico, poderá personalizar as cores do padrão na <a href="/admin/settings.php?section=coursecolors">página de configurações de cores do curso</a>.';
$string['courseoverviewimagesource_coursepluspattern'] = 'Imagem do curso com fallback para um padrão geométrico (inalterado como apresentado pelo núcleo do Moodle)';
$string['courseoverviewimagesource_courseplusfallback'] = 'Imagem do curso com fallback para a imagem de fallback do resumo de cursos';
// ... ... Setting: Course overview fallback image.
$string['courseoverviewimagefallback'] = 'Imagem de fallback do resumo de cursos';
$string['courseoverviewimagefallback_desc'] = 'A imagem enviada aqui será usada como imagem de fallback do resumo de cursos assim que a configuração \'Fonte da imagem do resumo dos cursos\' for configurada dessa forma.<br />Observação: Se você configurar a \'Fonte da imagem do resumo dos cursos\' para usar a imagem de fallback, mas não enviar nenhuma imagem aqui, o padrão geométrico será usado como fallback de qualquer maneira.';

// Settings: Category index / site home tab.
$string['categoryindextab'] = 'Índice de categorias / Página inicial do site';
// ... Section: Course listing.
$string['courselistingheading'] = 'Listagem de cursos';
// ... ... Setting: Course listing presentation.
$string['courselistingpresentation'] = 'Apresentação da listagem de cursos';
$string['courselistingpresentation_desc'] = 'Com esta configuração, você pode modificar a aparência e comportamento da listagem de cursos nas páginas de índice de categoria e na página inicial do site. Como alternativa à maneira como o núcleo do Moodle os apresenta, você pode apresentar a listagem de cursos como cartões de curso (semelhante aos cartões de curso na página \'Meus cursos\') ou como lista de cursos (semelhante à lista de cursos na página \'Meus cursos\').';
$string['courselistingpresentation_nochange'] = 'Pesadelo do designer (inalterado como apresentado pelo núcleo do Moodle)';
$string['courselistingpresentation_cards'] = 'Cartões de curso';
$string['courselistingpresentation_list'] = 'Lista de cursos';
$string['courselistingpresentation_note'] = 'Atenção: Se você ativar cartões de curso ou listas de curso, a configuração <a href="{$a->url1}">coursesperpage</a> continuará sendo respeitada e controlará quantos cartões/linhas serão exibidos. No entanto, a configuração <a href="{$a->url2}">courseswithsummarieslimit</a> não terá mais efeito – todos os cursos serão exibidos com detalhes completos. Tenha cuidado para não definir <a href="{$a->url1}">coursesperpage</a> com valor muito alto para evitar tempos longos de carregamento em páginas com muitos cursos.';
// ... ... Setting: Course card column count.
$string['coursecardscolumncount'] = 'Contagem de colunas dos cartões de curso';
$string['coursecardscolumncount_desc'] = 'A grade de cartões de curso será apresentada de forma responsiva e suas colunas se ajustarão em telas menores. Com esta configuração, você controla apenas o número máximo de colunas na grade de cartões de curso em telas maiores. Definir o número máximo de colunas como 2 em vez de 3 pode fazer com que os cartões de curso pareçam mais espaçosos. Definir o número máximo de colunas como 1 também é possível e transformará efetivamente a listagem de cursos em uma lista vertical de cartões.';
// ... ... Setting: Show course image in the course listing.
$string['courselistinghowimage'] = 'Exibir imagem do curso na listagem de cursos';
$string['courselistinghowimage_desc'] = 'Com esta configuração, você controla se a imagem do curso é exibida na listagem de cursos ou não.';
// ... ... Setting: Show course contacts in the course listing.
$string['courselistingshowcontacts'] = 'Exibir contatos do curso na listagem de cursos';
$string['courselistingshowcontacts_desc'] = 'Com esta configuração, você controla se as fotos dos contatos do curso são exibidas na listagem de cursos ou não. Observação: As fotos dos contatos são exibidas juntamente com a imagem do curso, portanto, exibir contatos do curso sem exibir a imagem do curso não é possível.';
// ... ... Setting: Show course shortname in the course listing.
$string['courselistinghowshortname'] = 'Exibir nome breve do curso na listagem de cursos';
$string['courselistinghowshortname_desc'] = 'Com esta configuração, você controla se o nome breve do curso é exibido na listagem de cursos ou não.';
// ... ... Setting: Show course category in the course listing.
$string['courselistinghowcategory'] = 'Exibir categoria do curso na listagem de cursos';
$string['courselistinghowcategory_desc'] = 'Com esta configuração, você controla se a categoria do curso é exibida na listagem de cursos ou não.';
// ... ... Setting: Show course completion progress in the course listing.
$string['courselistinghowprogress'] = 'Exibir progresso de conclusão do curso na listagem de cursos';
$string['courselistinghowprogress_desc'] = 'Com esta configuração, você controla se o progresso de conclusão do curso é exibido na listagem de cursos ou não.';
// ... ... Setting: Course completion progress style in the course listing.
$string['courseistingprogressstyle'] = 'Estilo do progresso de conclusão na listagem de cursos';
$string['courseistingprogressstyle_desc'] = 'Com esta configuração, você controla como o progresso de conclusão do curso é exibido na listagem de cursos. Você pode escolher entre um simples texto com porcentagem ou uma barra de progresso.';
$string['courseistingprogressstyle_percentage'] = 'Texto com porcentagem';
$string['courseistingprogressstyle_bar'] = 'Barra de progresso';
// ... ... Setting: Show course enrolment icons in the course listing.
$string['courselistinghowenrolicons'] = 'Exibir ícones de inscrição na listagem de cursos';
$string['courselistinghowenrolicons_desc'] = 'Com esta configuração, você controla se os ícones de inscrição do curso são exibidos na listagem de cursos ou não.';
// ... ... Setting: Show course fields in the course listing.
$string['courselistingshowfields'] = 'Exibir campos personalizados do curso na listagem de cursos';
$string['courselistingshowfields_desc'] = 'Com esta configuração, você controla se os campos personalizados do curso são exibidos na listagem de cursos ou não.';
// ... ... Setting: Select course fields to be shown in the course listing.
$string['courselistingselectfields'] = 'Selecionar campos personalizados do curso para exibição';
$string['courselistingselectfields_desc'] = 'Com esta configuração, você pode selecionar quais campos personalizados específicos do curso são exibidos na listagem de cursos. Se nenhum for selecionado, nenhum campo será exibido.';
$string['courselistingselectfields_nofield'] = 'Com esta configuração, você pode selecionar quais campos personalizados específicos do curso são exibidos na listagem de cursos. Ainda não há nenhum campo personalizado de curso utilizável. Acesse <a href="{$a->url}">{$a->linktitle}</a> e crie um campo personalizado de curso primeiro.';
// ... ... Setting: Style course fields in the course listing.
$string['courselistingstylefields'] = 'Estilo dos campos de curso na listagem de cursos';
$string['courselistingstylefields_desc'] = 'Com esta configuração, você pode controlar como os campos personalizados do curso são exibidos na listagem de cursos. Você pode escolher entre exibi-los como texto (mostrando o valor do campo juntamente com o nome do campo como rótulo) ou como distintivo/badge (mostrando apenas o valor do campo).';
// ... ... Setting: Show goto button in the course listing.
$string['courselistinghowgoto'] = 'Exibir botão de acesso na listagem de cursos';
$string['courselistinghowgoto_desc'] = 'Com esta configuração, você controla se um botão \'Acessar curso\' é exibido na listagem de cursos ou não. Se esta configuração estiver desativada, o usuário ainda poderá acessar o curso clicando no título ou na imagem do curso.';
$string['courselistinggoto'] = 'Acessar curso';
// ... ... Setting: Show details popup in the course listing.
$string['courselistinghowpopup'] = 'Exibir popup de detalhes na listagem de cursos';
$string['courselistinghowpopup_desc'] = 'Com esta configuração, você controla se um botão \'Detalhes do curso\' é exibido na listagem de cursos ou não. Com este botão, o usuário pode abrir um popup de detalhes contendo o sumário do curso, os contatos do curso e os campos personalizados. O popup conterá essas informações independentemente de você tê-las ativado no próprio cartão/linha do curso ou não.';
$string['courselistingpopup'] = 'Detalhes';
$string['courselistingummary'] = 'Sumário do curso';
$string['courselistingnosummary'] = 'Este curso não possui um sumário';
$string['courselistingcontacts'] = 'Contato do curso';
$string['courselistingviewprofile'] = 'Ver perfil';
$string['courselistingfields'] = 'Classificação do curso';
// ... Section: Category listing.
$string['categorylistingheading'] = 'Listagem de categorias';
// ... ... Setting: Category listing presentation.
$string['categorylistingpresentation'] = 'Apresentação da listagem de categorias';
$string['categorylistingpresentation_desc'] = 'Com esta configuração, você pode modificar a aparência e o comportamento da listagem de categorias nas páginas de índice de categorias e na página inicial do site. Como alternativa à forma como o núcleo do Moodle as apresenta, você pode apresentar a listagem de categorias como uma lista moderna de caixas/cartões.';
$string['categorylistingpresentation_nochange'] = 'Pesadelo do designer (inalterado como apresentado pelo núcleo do Moodle)';
$string['categorylistingpresentation_boxlist'] = 'Lista de caixas';
$string['categorylistingpresentation_note'] = 'Atenção: Se você ativou a configuração \'Apresentação da listagem de cursos\' acima, recomendamos ativar esta configuração também. Ambas foram projetadas para funcionar juntas.';

// Settings: Course tab.
$string['coursetab'] = 'Curso';
// ... Section: Course header.
$string['courseheaderheading'] = 'Cabeçalho do curso';
// ... ... Setting: Enable enhanced course header.
$string['courseheaderenabled'] = 'Habilitar cabeçalho aprimorado do curso';
$string['courseheaderenabled_desc'] = 'Quando ativado, o cabeçalho do curso (que é apenas o título do curso no núcleo do Moodle) é aprimorado com elementos adicionais, como a imagem do curso (que pode ser enviada nas configurações do curso) e outros metadados do curso, dependendo de como você configurar o cabeçalho detalhadamente.';
$string['courseheaderenabled_help'] = 'Quando ativado, o cabeçalho do curso é aprimorado com elementos adicionais, como a imagem do curso e outros metadados do curso, dependendo de como você configurar o cabeçalho detalhadamente.';
// ... ... Setting: Course header layout.
$string['courseheaderlayout'] = 'Layout do cabeçalho do curso';
$string['courseheaderlayout_desc'] = 'Com esta configuração, você controla o layout do cabeçalho do curso que exibe o título e os metadados do curso. Você pode escolher entre vários layouts predefinidos. Alguns layouts apresentam uma imagem de cabeçalho do curso em superfície total e outros apresentam uma imagem de cabeçalho cobrindo parcialmente a área.';
$string['courseheaderlayout_help'] = 'O layout do cabeçalho do curso que exibe o título e os metadados do curso.';
$string['courseheaderlayoutstacked'] = 'Título do curso sobreposto em imagem de cabeçalho de superfície total';
$string['courseheaderlayoutheadingabove'] = 'Título do curso acima da imagem de cabeçalho de superfície total';
// ... ... Setting: Course header image source.
$string['courseheaderimagesource'] = 'Origem da imagem do cabeçalho do curso';
$string['courseheaderimagesource_desc'] = 'Vários layouts de cabeçalho de curso contêm a apresentação de uma imagem de cabeçalho do curso. Com esta configuração, você controla a origem dessa imagem.';
$string['courseheaderimagesource_explanation'] = 'Explicação dos termos: <br /><ul><li><em>Imagem do curso</em>: A imagem do curso enviada nas configurações de um curso específico com base na funcionalidade nativa do Moodle.</li><li><em>Imagem global de cabeçalho do curso</em>: A imagem enviada na configuração \'Imagem global do cabeçalho do curso\' abaixo.</li><li><em>Imagem dedicada do cabeçalho do curso</em>: Uma imagem dedicada de cabeçalho que pode ser enviada nas configurações de um curso específico. Assim que você define esta configuração para uma opção contendo imagem dedicada, um campo adicional de upload de arquivo aparece na página de configurações de cada curso. Além disso, para melhorar a estrutura das configurações do curso, ela é combinada com a configuração nativa \'Imagem do curso\' sob uma nova seção \'Imagens do curso\'.</li></ul>';
$string['courseheaderimagesource_courseplusglobal'] = 'Imagem do curso com fallback para a imagem global do cabeçalho do curso';
$string['courseheaderimagesource_coursenoglobal'] = 'Imagem do curso sem fallback para a imagem global do cabeçalho do curso';
$string['courseheaderimagesource_dedicatedplusfallback'] = 'Imagem dedicada do cabeçalho do curso com fallback para a imagem global do cabeçalho do curso';
$string['courseheaderimagesource_dedicatednofallback'] = 'Imagem dedicada do cabeçalho do curso sem fallback para a imagem global do cabeçalho do curso';
$string['courseheaderimagesource_dedicatedpluscourseplusfallback'] = 'Imagem dedicada do cabeçalho do curso com fallback para a imagem do curso e depois para a imagem global do cabeçalho do curso';
$string['courseheaderimagesource_dedicatedpluscoursenofallback'] = 'Imagem dedicada do cabeçalho do curso com fallback para a imagem do curso, mas sem fallback para a imagem global do cabeçalho do curso';
$string['courseheaderimagesource_global'] = 'Imagem global do cabeçalho do curso para todos os cursos';
$string['courseimagesheading'] = 'Imagens do curso';
$string['courseheaderimage'] = 'Imagem do cabeçalho do curso';
$string['courseheaderimageplusfallback'] = 'Imagem do cabeçalho do curso'; // This string is just there to make the help_icon class happy but is not used anywhere.
$string['courseheaderimageplusfallback_help'] = 'A imagem do cabeçalho do curso é exibida no cabeçalho no topo da página do curso. Se você não enviar uma imagem aqui, uma imagem global do cabeçalho do curso será apresentada.';
$string['courseheaderimagenofallback'] = 'Imagem do cabeçalho do curso'; // This string is just there to make the help_icon class happy but is not used anywhere.
$string['courseheaderimagenofallback_help'] = 'A imagem do cabeçalho do curso é exibida no cabeçalho no topo da página do curso. Se você não enviar uma imagem aqui, o cabeçalho do curso mostrará apenas o título do curso.';
$string['courseheaderimagenoimage'] = 'Imagem do cabeçalho do curso'; // This string is just there to make the help_icon class happy but is not used anywhere.
$string['courseheaderimagenoimage_help'] = 'A imagem do cabeçalho do curso é exibida no cabeçalho no topo da página do curso. Se você não enviar uma imagem aqui, o cabeçalho do curso mostrará um fundo simples.';
// ... ... Setting: Global course header image.
$string['courseheaderimageglobal'] = 'Imagem global do cabeçalho do curso';
$string['courseheaderimageglobal_desc'] = 'A imagem enviada aqui é usada como imagem global do cabeçalho do curso na cascata configurada na opção \'Origem da imagem do cabeçalho do curso\'.';
// ... ... Setting: Course header image requirement.
$string['courseheaderimagerequirement'] = 'Requisito de imagem do cabeçalho do curso';
$string['courseheaderimagerequirement_desc'] = 'Os layouts de cabeçalho do curso são projetados principalmente para exibir uma imagem de curso e a maioria dos layouts aprimorados perde qualidade visual sem a imagem. Com esta configuração, você controla se o cabeçalho aprimorado é exibido mesmo quando uma imagem não puder ser determinada (porque nenhuma imagem foi enviada no curso e nenhuma imagem de fallback foi configurada) ou se o cabeçalho padrão do Moodle deve ser exibido. Observe que, no último caso, todos os elementos adicionais do cabeçalho (como contatos do curso ou campos personalizados) também não serão exibidos.';
$string['courseheaderimagerequirement_standardonly'] = 'Exibir cabeçalho padrão do curso se nenhuma imagem for determinada';
$string['courseheaderimagerequirement_enhancedwithoutimage'] = 'Exibir cabeçalho aprimorado do curso mesmo se nenhuma imagem for determinada';
// ... ... Setting: Adopt course image as course header image.
$string['courseheaderimageadoptcourseimage'] = 'Adotar imagem do curso como imagem do cabeçalho';
$string['courseheaderimageadoptcourseimage_desc'] = 'A imagem do curso e a imagem dedicada do cabeçalho do curso são duas imagens separadas, enviadas em dois campos distintos nas configurações do curso. Se um professor já enviou uma imagem de curso mas não uma imagem dedicada de cabeçalho, pode ser conveniente reutilizar a imagem do curso existente como imagem de cabeçalho sem ter que baixar e reenviar o mesmo arquivo. Com esta configuração, você habilita o botão \'Adotar imagem do curso\' no campo \'Imagem do cabeçalho do curso\' nas configurações do curso. Esse botão só é exibido enquanto nenhuma imagem de cabeçalho tiver sido enviada mas uma imagem do curso já existir. Ao clicar no botão, a imagem do curso existente é copiada para o campo de imagem do cabeçalho. Observe que este é apenas um recurso de conveniência na página de configurações do curso. A imagem copiada só é salva permanentemente quando o professor salva as configurações do curso.';
$string['courseheaderimageadoptbutton'] = 'Adotar imagem do curso como imagem do cabeçalho';
$string['courseheaderimageadoptconfirmtitle'] = 'Adotar imagem do curso';
$string['courseheaderimageadoptconfirmquestion'] = 'Deseja copiar a imagem do curso existente como imagem do cabeçalho do curso?';
// ... ... Setting: Course header height.
$string['courseheaderheight'] = 'Altura do cabeçalho do curso';
$string['courseheaderheight_desc'] = 'Com esta configuração, você controla a altura do cabeçalho do curso apresentado.';
$string['courseheaderheight_help'] = 'A altura do cabeçalho do curso apresentado.';
// ... ... Setting: Course header canvas border.
$string['courseheadercanvasborder'] = 'Borda da tela de fundo do cabeçalho do curso';
$string['courseheadercanvasborder_desc'] = 'Com esta configuração, você controla a borda da tela de fundo do cabeçalho do curso.';
$string['courseheadercanvasborder_none'] = 'Sem borda';
$string['courseheadercanvasborder_grey'] = 'Borda cinza';
$string['courseheadercanvasborder_brandcolor'] = 'Borda na cor da marca';
$string['courseheadercanvasborder_help'] = 'O estilo da borda da tela de fundo do cabeçalho do curso.';
// ... ... Setting: Course header canvas background.
$string['courseheadercanvasbackground'] = 'Fundo da tela do cabeçalho do curso';
$string['courseheadercanvasbackground_desc'] = 'Com esta configuração, você controla o fundo da tela do cabeçalho do curso.';
$string['courseheadercanvasbackground_transparent'] = 'Transparente';
$string['courseheadercanvasbackground_white'] = 'Branco';
$string['courseheadercanvasbackground_lightgrey'] = 'Cinza claro';
$string['courseheadercanvasbackground_lightbrandcolor'] = 'Cor da marca clara';
$string['courseheadercanvasbackground_brandcolorgradientlight'] = 'Gradiente claro na cor da marca';
$string['courseheadercanvasbackground_brandcolorgradientfull'] = 'Gradiente completo na cor da marca';
$string['courseheadercanvasbackground_help'] = 'A cor de fundo da tela do cabeçalho do curso.';
// ... ... Setting: Course header text on image style.
$string['courseheadertextonimagestyle'] = 'Estilo do texto sobre a imagem do cabeçalho';
$string['courseheadertextonimagestyle_desc'] = 'Com esta configuração, você controla o estilo do texto dos elementos localizados sobre a imagem do cabeçalho do curso.';
$string['courseheadertextonimagestyle_help'] = 'O estilo do texto dos elementos localizados sobre a imagem do cabeçalho do curso.';
$string['courseheadertextonimagestyle_light'] = 'Claro (fonte clara para imagens de fundo escuras)';
$string['courseheadertextonimagestyle_lightshadow'] = 'Claro com sombra (fonte clara com sombra escura para imagens de fundo escuras)';
$string['courseheadertextonimagestyle_lightbg'] = 'Claro com fundo (fonte clara com fundo semi-transparente para imagens de fundo escuras)';
$string['courseheadertextonimagestyle_dark'] = 'Escuro (fonte escura para imagens de fundo claras)';
$string['courseheadertextonimagestyle_darkshadow'] = 'Escuro com sombra (fonte escura com sombra clara para imagens de fundo claras)';
$string['courseheadertextonimagestyle_darkbg'] = 'Escuro com fundo (fonte escura com fundo semi-transparente para imagens de fundo claras)';
// ... ... Setting: Course header image position.
$string['courseheaderimageposition'] = 'Posição da imagem do cabeçalho do curso';
$string['courseheaderimageposition_desc'] = 'Com esta configuração, você controla o posicionamento da imagem do cabeçalho do curso dentro do seu container. O primeiro valor é a posição horizontal e o segundo valor é a posição vertical.';
$string['courseheaderimageposition_help'] = 'O posicionamento da imagem do cabeçalho do curso dentro do seu container. O primeiro valor é a posição horizontal e o segundo valor é a posição vertical.';
// ... ... Setting: Show course contacts in the course header.
$string['courseheadershowcontacts'] = 'Exibir contatos do curso no cabeçalho';
$string['courseheadershowcontacts_desc'] = 'Com esta configuração, você pode habilitar a exibição dos contatos do curso no cabeçalho do curso.';
// ... ... Setting: Show course shortname in the course header.
$string['courseheadershowshortname'] = 'Exibir nome breve do curso no cabeçalho';
$string['courseheadershowshortname_desc'] = 'Com esta configuração, você pode habilitar a exibição do nome breve do curso no cabeçalho do curso.';
// ... ... Setting: Show course category in the course header.
$string['courseheadershowcategory'] = 'Exibir categoria do curso no cabeçalho';
$string['courseheadershowcategory_desc'] = 'Com esta configuração, você pode habilitar a exibição da categoria do curso no cabeçalho do curso.';
// ... ... Setting: Show course completion progress in the course header.
$string['courseheadershowprogress'] = 'Exibir progresso de conclusão no cabeçalho do curso';
$string['courseheadershowprogress_desc'] = 'Com esta configuração, você pode habilitar a exibição do progresso de conclusão no cabeçalho do curso.';
// ... ... Setting: Course completion progress style in the course header.
$string['courseheaderprogressstyle'] = 'Estilo do progresso de conclusão no cabeçalho do curso';
$string['courseheaderprogressstyle_desc'] = 'Com esta configuração, você controla como o progresso de conclusão do curso é exibido no cabeçalho. Você pode escolher entre um simples texto com porcentagem ou uma barra de progresso.';
$string['aria:courseprogress'] = 'Progresso do curso:';
$string['completepercent'] = '{$a}% concluído';
// ... ... Setting: Show course fields in the course header.
$string['courseheadershowfields'] = 'Exibir campos personalizados no cabeçalho do curso';
$string['courseheadershowfields_desc'] = 'Com esta configuração, você pode habilitar a exibição dos campos personalizados no cabeçalho do curso.';
// ... ... Setting: Select course fields to be shown in the course header.
$string['courseheaderselectfields'] = 'Selecionar campos personalizados para o cabeçalho do curso';
$string['courseheaderselectfields_desc'] = 'Com esta configuração, você pode selecionar quais campos personalizados específicos do curso são exibidos no cabeçalho. Se nenhum for selecionado, nenhum campo será exibido.';
$string['courseheaderselectfields_nofield'] = 'Com esta configuração, você pode selecionar quais campos personalizados específicos do curso são exibidos no cabeçalho. Ainda não há nenhum campo personalizado de curso utilizável. Acesse <a href="{$a->url}">{$a->linktitle}</a> e crie um campo personalizado de curso primeiro.';
// ... ... Setting: Style course fields in the course header.
$string['courseheaderstylefields'] = 'Estilo dos campos personalizados no cabeçalho do curso';
$string['courseheaderstylefields_desc'] = 'Com esta configuração, você pode controlar como os campos personalizados do curso são exibidos no cabeçalho. Você pode escolher entre exibi-los como texto (mostrando o valor do campo juntamente com o nome do campo como rótulo) ou como distintivo/badge (mostrando apenas o valor do campo).';
// ... ... Setting: Show details popup in the course header.
$string['courseheadershowpopup'] = 'Exibir popup de detalhes no cabeçalho do curso';
$string['courseheadershowpopup_desc'] = 'Com esta configuração, você pode habilitar a exibição do sumário do curso no cabeçalho através de um popup de detalhes.';
$string['courseheadershowpopup_label'] = 'Detalhes do curso';
// ... ... Setting: Show edit icon in the course header.
$string['courseheadershowediticon'] = 'Exibir ícone de edição no cabeçalho do curso';
$string['courseheadershowediticon_desc'] = 'Com esta configuração, você pode habilitar a exibição de um ícone de edição no cabeçalho do curso quando o modo de edição estiver ativado. Este ícone ajuda os professores a encontrar e acessar facilmente as configurações do cabeçalho do curso. Observe que exibir esse ícone de edição só faz sentido se você tiver ativado sobreposições de curso ao mesmo tempo ou se a fonte da imagem do cabeçalho estiver configurada para usar a imagem do curso.';
$string['courseheadershowediticon_label'] = 'Editar configurações do cabeçalho do curso';
// ... ... Setting: Course header layouts exclusion list.
$string['courseheaderlayoutexclusionlist'] = 'Lista de exclusão de layouts de cabeçalho do curso';
$string['courseheaderlayoutexclusionlist_desc'] = 'Com esta configuração, você pode excluir layouts específicos de cabeçalho de ficarem disponíveis para sobreposições no curso. Os layouts selecionados não aparecerão nas configurações do curso para os professores escolherem, mas o administrador ainda poderá usá-los globalmente. Isso permite restringir quais layouts estão disponíveis para os editores de curso, mantendo o controle administrativo sobre a configuração global. Observe que o layout selecionado pelo administrador acima nunca será excluído das configurações do curso, mesmo se você marcá-lo aqui.';
// ... ... Setting: Course format exclusion list.
$string['courseheaderformatexclusionlist'] = 'Lista de exclusão de formatos de curso';
$string['courseheaderformatexclusionlist_desc'] = 'Com esta configuração, você pode excluir formatos de curso específicos do recurso de cabeçalho de curso. Para cursos que utilizam os formatos selecionados, o cabeçalho do curso não será modificado, independentemente das outras configurações. Isso permite excluir formatos de curso que não funcionam bem com o cabeçalho aprimorado ou que possuem sua própria implementação de cabeçalho.';
// ... ... Setting: Transfer course-specific header settings during course import.
$string['courseheaderimporttransfer'] = 'Transferir configurações de cabeçalho específicas do curso durante a importação';
$string['courseheaderimporttransfer_desc'] = 'Com esta configuração, você pode controlar se as configurações do cabeçalho do curso e a imagem do cabeçalho definidas nas configurações de um curso específico são transferidas para outro curso durante a importação. Se definido como "Sempre", todas as configurações de cabeçalho serão copiadas do curso de origem para o curso de destino, independentemente de o professor importar um curso inteiro ou apenas uma fração. Se definido como "Nunca", as configurações não serão transferidas. Se definido como "Controlado por permissão", a transferência dependerá de o usuário que executa a importação possuir a permissão "theme/boost_union:transfercourseheaderduringimport" no curso de destino.';
$string['courseheaderrestoreoption'] = 'Incluir configurações de cabeçalho do curso';
// ... Section: Breadcrumbs.
$string['breadcrumbsheading'] = 'Trilha de navegação (Breadcrumbs)';
// ... ... Setting: Course category breadcrumb.
$string['categorybreadcrumbs'] = 'Exibir trilha de categorias no cabeçalho do curso';
$string['categorybreadcrumbs_desc'] = 'Por padrão, a trilha de navegação das categorias de curso não é exibida nas páginas de curso no cabeçalho. Com esta configuração, você pode exibir a trilha de categorias no cabeçalho do curso acima do nome do curso.';
// ... Section: Course index.
$string['courseindexheading'] = 'Índice do curso';
// ... ... Setting: Course index.
$string['courseindexmodiconenabled'] = 'Exibir ícones do tipo de atividade no índice do curso';
$string['courseindexmodiconenabled_desc'] = 'Quando ativado, o ícone correspondente ao tipo de atividade é exibido na frente da linha do índice com o título da atividade. Ao fazer isso, o tipo de atividade substitui o indicador de conclusão (que é movido do início para o final da linha do índice) ou é colorido pela cor do estado de conclusão.';
$string['courseindexcompletioninfoposition'] = 'Posição da indicação de conclusão da atividade';
$string['courseindexcompletioninfoposition_desc'] = 'Escolha a posição onde a indicação de conclusão é exibida. <em>Final da linha</em> exibe o indicador de conclusão padrão no final da linha do índice do curso. <em>Início da linha</em> exibe o indicador de conclusão padrão no início da linha do índice do curso. <em>Cor do ícone</em> não exibe o indicador de conclusão padrão, mas codifica a informação de conclusão como fundo do ícone do módulo do curso.';
$string['courseindexcompletioninfopositionendofline'] = 'Final da linha';
$string['courseindexcompletioninfopositioniconcolor'] = 'Cor do ícone';
$string['courseindexcompletioninfopositionstartofline'] = 'Início da linha';

// Settings: E-Mail branding tab.
$string['emailbrandingtab'] = 'Identidade visual de e-mails';
$string['templateemailhtmlprefix'] = '';
$string['templateemailhtmlsuffix'] = '';
$string['templateemailtextprefix'] = '';
$string['templateemailtextsuffix'] = '';
// ... Section: E-Mails introduction.
$string['emailbrandingintroheading'] = 'Introdução';
$string['emailbrandingintronote'] = 'Atenção: Esta é uma funcionalidade avançada que usa soluções alternativas para fornecer opções de identidade visual para e-mails. Siga as instruções atentamente.';
$string['emailbrandinginstruction'] = 'Instruções passo a passo';
$string['emailbrandinginstruction0'] = 'Com este recurso do Boost Union, você pode aplicar identidade visual a todos os e-mails enviados pelo Moodle.';
$string['emailbrandinginstructionli1'] = 'Acesse a <a href="{$a->url}" target="_blank">página de personalização de idioma</a> para abrir o pacote de idiomas <em>{$a->lang}</em> para edição.';
$string['emailbrandinginstructionli2'] = 'Procure e modifique estas strings no pacote de idiomas do <code>theme_boost_union</code>:';
$string['emailbrandinginstructionli2li1'] = '<code>templateemailhtmlprefix</code>: Este trecho será adicionado <em>no início / antes do corpo</em> de todos os <em>e-mails em HTML</em> enviados pelo Moodle.';
$string['emailbrandinginstructionli2li2'] = '<code>templateemailhtmlsuffix</code>: Este trecho será adicionado <em>no final / após o corpo</em> de todos os <em>e-mails em HTML</em> enviados pelo Moodle.';
$string['emailbrandinginstructionli2li3'] = '<code>templateemailtextprefix</code>: Este trecho será adicionado <em>no início / antes do corpo</em> de todos os <em>e-mails em texto sem formatação</em> enviados pelo Moodle.';
$string['emailbrandinginstructionli2li4'] = '<code>templateemailtextsuffix</code>: Este trecho será adicionado <em>no final / após o corpo</em> de todos os <em>e-mails em texto sem formatação</em> enviados pelo Moodle.';
$string['emailbrandinginstructionli3'] = 'Salve as alterações no pacote de idiomas.';
$string['emailbrandinginstructionli4'] = 'Retorne a esta página e veja as pré-visualizações de e-mail abaixo.';
$string['emailbrandingpitfalls'] = 'Cuidados e limitações';
$string['emailbrandingpitfalls0'] = 'Ao usar este recurso, existem alguns pontos de atenção que você deve conhecer:';
$string['emailbrandingpitfallsli1'] = 'É obrigatório modificar as strings do pacote de idiomas do <em>idioma padrão atual</em> deste site. Mesmo se você tiver vários pacotes de idiomas instalados, apenas as alterações no idioma padrão terão efeito.';
$string['emailbrandingpitfallsli2'] = 'Não é possível respeitar o idioma individual de cada destinatário. Portanto, você deve usar termos neutros/independentes de idioma em seus trechos de e-mail.';
$string['emailbrandingpitfallsli3'] = 'Se você alterar o idioma padrão do site no futuro, precisará migrar as strings modificadas para o novo pacote de idiomas padrão.';
$string['emailbrandingpitfallsli4'] = 'Em e-mails de texto sem formatação, uma quebra de linha e uma linha vazia são adicionadas automaticamente após o prefixo e uma linha vazia é adicionada automaticamente antes do sufixo para garantir espaçamento adequado.';
$string['emailbrandingpitfallsli5'] = 'Em e-mails em HTML, o prefixo e o sufixo são adicionados diretamente antes e após o corpo do e-mail. Isso permite trabalhar com tags HTML livremente, mas você precisará gerenciar o espaçamento ao redor do corpo você mesmo.';
$string['emailbrandingpitfallsli6'] = 'Em e-mails em HTML, você pode abrir uma tag HTML no prefixo e fechar a tag no sufixo sem problemas. Lembre-se apenas de manter o HTML resultante válido.';
// ... Section: HTML E-Mails.
$string['emailbrandinghtmlheading'] = 'Pré-visualização de e-mail em HTML';
$string['emailbrandinghtmlintro'] = 'Esta é uma pré-visualização de um e-mail em HTML com base nos prefixos e sufixos atualmente definidos no pacote de idiomas.';
$string['emailbrandinghtmlnopreview'] = 'Até o momento, os e-mails em HTML não foram personalizados com este recurso. Os e-mails serão gerados e enviados normalmente.';
$string['emailbrandinghtmldemobody'] = '<p>O corpo do e-mail começa aqui.</p><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p><p>Id donec ultrices tincidunt arcu non sodales. Id volutpat lacus laoreet non curabitur gravida arcu.</p><p>Cursus turpis massa tincidunt dui. Pellentesque nec nam aliquam sem et tortor consequat id. In ornare quam viverra orci sagittis eu volutpat. Sem nulla pharetra diam sit amet nisl suscipit. Justo donec enim diam vulputate ut pharetra.</p><p>O corpo do e-mail termina aqui.</p>';
// ... Section: Plaintext E-Mails.
$string['emailbrandingtextheading'] = 'Pré-visualização de e-mail em texto sem formatação';
$string['emailbrandingtextintro'] = 'Esta é uma pré-visualização de um e-mail em texto sem formatação com base nos prefixos e sufixos atualmente definidos no pacote de idiomas.';
$string['emailbrandingtextnopreview'] = 'Até o momento, os e-mails em texto sem formatação não foram personalizados com este recurso. Os e-mails serão gerados e enviados normalmente.';
$string['emailbrandingtextdemobody'] = 'O corpo do e-mail começa aqui.

Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.

Id donec ultrices tincidunt arcu non sodales. Id volutpat lacus laoreet non curabitur gravida arcu.

Cursus turpis massa tincidunt dui. Pellentesque nec nam aliquam sem et tortor consequat id. In ornare quam viverra orci sagittis eu volutpat. Sem nulla pharetra diam sit amet nisl suscipit. Justo donec enim diam vulputate ut pharetra.

O corpo do e-mail termina aqui.';

// Settings: Resources tab.
$string['resourcestab'] = 'Recursos';
$string['resourcescachecontrolnote'] = 'Observe que os arquivos são enviados ao navegador com o cabeçalho \'Cache-Control\' definido, instruindo o navegador a armazenar o arquivo em cache. Se você tiver certeza de que não alterará o arquivo em um futuro próximo, poderá usar a URL persistente para vincular o arquivo. No entanto, se planeja modificar um arquivo mantendo o mesmo nome de vez em quando, use a URL com versão (revisioned) e atualize os links onde o arquivo foi usado sempre que atualizá-lo, evitando que os navegadores mostrem versões antigas em cache.';
// ... Section: Additional resources.
$string['additionalresourcesheading'] = 'Recursos adicionais';
// ... ... Setting: Additional resources.
$string['additionalresourcessetting'] = 'Recursos adicionais';
$string['additionalresourcessetting_desc'] = 'Com esta configuração, você pode enviar recursos adicionais para o tema. A vantagem de enviar arquivos para esta área de arquivos é que eles podem ser entregues sem a verificação de login do usuário. É por isso também que você deve adicionar apenas arquivos não críticos aos quais todos possam ter acesso e que não precisem de proteção por login. Assim que você enviar pelo menos um arquivo para esta área e salvar as configurações, uma lista aparecerá abaixo fornecendo a URL para referenciar cada arquivo.';
// ... ... Information: Additional resources list.
$string['additionalresourceslistsetting'] = 'Lista de recursos adicionais';
$string['additionalresourceslistsetting_desc'] = 'Esta é a lista de arquivos que você enviou para a área de arquivos de recursos adicionais. As URLs fornecidas podem ser usadas para vincular esses arquivos no seu CSS personalizado, no rodapé ou onde quer que precise usar arquivos enviados sem campo de upload direto.';
$string['additionalresourcesfileurlpersistent'] = 'URL (persistente)';
$string['additionalresourcesfileurlrevisioned'] = 'URL (com versão / revisioned)';
// ... Section: Custom fonts.
$string['customfontsheading'] = 'Fontes personalizadas';
// ... ... Setting: Custom fonts.
$string['customfontssetting'] = 'Fontes personalizadas';
$string['customfontssetting_desc'] = 'Com esta configuração, você pode enviar fontes personalizadas para o tema. A vantagem de enviar fontes para esta área de arquivos é que elas podem ser entregues sem a verificação de login e podem ser usadas como fontes instaladas localmente em qualquer lugar do site. Assim que você enviar pelo menos uma fonte e salvar as configurações, uma lista aparecerá abaixo fornecendo trechos de código CSS como modelo para referenciar as fontes no seu SCSS personalizado.';
// ... ... Information: Custom fonts list.
$string['customfontslistsetting'] = 'Lista de fontes personalizadas';
$string['customfontslistsetting_desc'] = 'Esta é a lista de fontes que você enviou para a área de fontes personalizadas. Os trechos de CSS fornecidos podem ser usados para adicionar essas fontes ao seu SCSS personalizado. Observe que você precisará configurar o formato da fonte e as propriedades CSS font-family, font-style e font-weight manualmente por enquanto, pois o Boost Union ainda não analisa os arquivos de fonte.';

// Settings: H5P tab.
$string['h5ptab'] = 'H5P';
// ... Section: Raw CSS for H5P.
$string['cssh5pheading'] = 'CSS bruto para H5P';
// ... ... Setting: Raw CSS for H5P.
$string['cssh5psetting'] = 'CSS bruto para H5P';
$string['cssh5psetting_desc'] = 'Use este campo para fornecer código CSS que será aplicado à apresentação do conteúdo H5P pelo mod_h5p e mod_hvp. Inspecione os tipos de conteúdo H5P para encontrar os seletores CSS necessários.';
// ... Section: Content width.
$string['contentwidthheading'] = 'Largura do conteúdo';
// ... ... Setting: H5P content bank max width.
$string['h5pcontentmaxwidthsetting'] = 'Largura máxima do banco de conteúdo H5P';
$string['h5pcontentmaxwidthsetting_desc'] = 'Com esta configuração, você pode sobrepor a largura do banco de conteúdo H5P do Moodle sem modificações manuais no SCSS. Esta largura é usada para o editor H5P dentro do banco de conteúdo. Ela <em>não</em> é usada para a largura da atividade H5P. Por padrão, o Moodle usa uma largura máxima do banco de conteúdo H5P de 960px. Você pode inserir outros valores em pixels como 1200px, valores percentuais como 100% ou valores em viewport como 90vw.';

// Settings: Mobile tab.
$string['mobiletab'] = 'Dispositivos móveis';
// ... Section: Mobile app.
$string['mobileappheading'] = 'Aplicativo móvel';
// ... ... Setting: Additional CSS for Mobile app.
$string['mobilecss'] = 'CSS adicional para o aplicativo móvel';
$string['mobilecss_desc'] = 'Com esta configuração, você pode escrever código CSS personalizado para personalizar a interface do seu aplicativo móvel. O código CSS será adicionado apenas à exibição do aplicativo móvel desta instância do Moodle e não será exibido na versão do navegador web. Leia mais sobre este recurso na <a href="https://moodledev.io/general/app/customisation/remote-themes#how-do-remote-themes-work">documentação de desenvolvedor do Moodle</a>.';
$string['mobilecss_set'] = 'Assim que você adicionar qualquer código CSS a esta configuração e salvá-la, a <a href="{$a->url}">configuração do núcleo do Moodle <em>mobilecssurl</em></a> será definida automaticamente com uma URL do tema Boost Union.';
$string['mobilecss_overwrite'] = 'Assim que você adicionar qualquer código CSS a esta configuração e salvá-la, a <a href="{$a->url}">configuração do núcleo do Moodle <em>mobilecssurl</em></a> será sobrescrita automaticamente com uma URL do tema Boost Union. Atualmente, esta configuração está definida como <a href="{$a->value}">{$a->value}</a>.';
$string['mobilecss_donotchange'] = 'Esta etapa é necessária para enviar o código CSS para o aplicativo móvel. Não altere a URL lá, a menos que realmente deseje remover o código CSS do aplicativo móvel novamente.';
// ... Section: Mobile appearance.
$string['mobileappearanceheading'] = 'Aparência móvel';
// ... ... Setting: Touch icon files for iOS.
$string['touchiconfilesios'] = 'Arquivos de ícone de toque para iOS (Touch icon)';
$string['touchiconfilesios_desc'] = 'Nesta configuração, você pode enviar arquivos usados como ícone na tela inicial assim que o site Moodle for adicionado à tela inicial do iOS como favorito.';
$string['touchiconfilesios_recommended'] = 'Arquivos recomendados para iOS:';
$string['touchiconfilesios_optional'] = 'Arquivos opcionais para iOS:';
$string['touchiconfilesios_example'] = 'Exemplo de nome de arquivo: apple-icon-152x152.png';
$string['touchiconfilesios_note'] = 'Os arquivos recomendados têm um bom tamanho para serem exibidos corretamente nos dispositivos iOS atuais e devem ser fornecidos. Os arquivos opcionais são (ou foram anteriormente) suportados por dispositivos iOS também, mas devem ser considerados estritamente opcionais, a menos que você precise oferecer suporte a um dispositivo legado específico.';
$string['touchiconfilesioslist'] = 'Lista de arquivos de ícone de toque para iOS';
$string['touchiconfilesioslist_desc'] = 'Esta é a lista de arquivos que você enviou para a área de arquivos de ícone de toque para iOS.';
$string['touchiconlistiosrecommendeduploaded'] = 'Este é um arquivo recomendado para ser usado como ícone de toque em dispositivos iOS e foi enviado com sucesso.';
$string['touchiconlistiosrecommendedmissing'] = 'Este é um arquivo recomendado para ser usado como ícone de toque em dispositivos iOS, mas não foi enviado corretamente.';
$string['touchiconlistiosoptionaluploaded'] = 'Este é um arquivo opcional para ser usado como ícone de toque em dispositivos iOS e foi enviado com sucesso.';
$string['touchiconlistiosoptionalmissing'] = 'Este é um arquivo opcional para ser usado como ícone de toque em dispositivos iOS e não foi enviado.';

// Settings: Feel page.
$string['configtitlefeel'] = 'Comportamento (Feel)';

// Settings: Navigation tab.
$string['navigationtab'] = 'Navegação';
// ... Section: Primary navigation.
$string['primarynavigationheading'] = 'Navegação primária';
// ... ... Settings: Hide nodes in primary navigation.
$string['hidenodesprimarynavigationsetting'] = 'Ocultar nós na navegação primária';
$string['hidenodesprimarynavigationsetting_desc'] = 'Com esta configuração, você pode ocultar um ou vários nós da navegação primária.<br /><br />
Observação: Aqui você só pode remover nós de navegação. Mas se quiser adicionar nós de navegação personalizados, considere usar a <a href="{$a->url}">funcionalidade de menus inteligentes (smart menus) do Boost Union</a>.';
$string['hidenodesprimarynavigationonlyguest'] = 'Este nó é exibido apenas para visitantes';
// ... ... Settings: Alternative logo link URL.
$string['alternativelogolinkurlsetting'] = 'URL alternativa do link do logotipo';
$string['alternativelogolinkurlsetting_desc'] = 'Com esta configuração, você pode definir uma URL de link alternativa que será usada como link no logotipo na barra de navegação. Você pode usar esta configuração para, por exemplo, direcionar para o site principal da sua organização em vez da página inicial do Moodle, mantendo uma barra de navegação homogênea em todos os sistemas da sua organização.';

// ... Section: User menu.
$string['usermenuheading'] = 'Menu do usuário';
// ... ... Settings: Show full name in the user menu.
$string['showfullnameinusermenussetting'] = 'Exibir nome completo no menu do usuário';
$string['showfullnameinusermenussetting_desc'] = 'Com esta configuração, você pode exibir o nome completo do usuário autenticado no topo do menu do usuário. Isso pode ser especialmente útil para situações de avaliação/prova onde os professores precisam confirmar que o usuário está conectado com sua própria conta, além de ajudar o próprio usuário. Ao contrário do tema Classic que mostra o nome completo na barra de navegação próximo ao avatar, esta abordagem não ocupa espaço raro na barra de navegação.';
$string['showfullnameinusermenussetting_loggedinas'] = 'Você está conectado como:';
// ... ... Settings: Add preferred language link to language menu.
$string['addpreferredlangsetting'] = 'Adicionar link de idioma preferido ao menu de idiomas';
$string['addpreferredlangsetting_desc'] = 'Com esta configuração, você pode adicionar a opção \'Definir idioma preferido\' ao menu de idiomas dentro do menu do usuário. Compreensivelmente, esta configuração só é processada se a opção <a href="{$a->url1}">Exibir menu de idiomas</a> estiver ativada e se pelo menos <a href="{$a->url2}">um segundo pacote de idiomas estiver instalado</a> e <a href="{$a->url3}">oferecido para seleção</a>.';
$string['setpreferredlanglink'] = 'Definir idioma preferido';
// ... Section: Navbar heading.
$string['navbarheading'] = 'Barra de navegação';
// Setting: Display login link as button.
$string['loginlinkbuttonenabled'] = 'Exibir link "Entrar" como botão';
$string['loginlinkbuttonenabled_desc'] = 'Com esta configuração, você pode fazer com que o link "Entrar" no topo da página seja exibido como um botão. Isso pode ajudar seus usuários a reconhecerem o fato de que ainda não estão conectados.';
// ... ... Setting: Show starred courses popover in the navbar.
$string['shownavbarstarredcoursessetting'] = 'Exibir menu de cursos favoritos na barra de navegação';
$string['shownavbarstarredcoursessetting_desc'] = 'Com esta configuração, você pode exibir um menu popover com links para cursos favoritados ao lado dos menus de mensagens e notificações.';
$string['shownavbarstarredcourses_config'] = 'Definir cursos favoritos na página \'{$a}\'';
$string['shownavbarstarredcourses_label'] = 'Cursos favoritos';
// ... ... Setting: Starred courses popover cog icon link target.
$string['starredcourseslinktargetsetting'] = 'Destino do ícone de engrenagem do popover de cursos favoritos';
$string['starredcourseslinktargetsetting_desc'] = 'Com esta configuração, você pode definir o destino do link do ícone de engrenagem no popover de cursos favoritos. Por padrão, a engrenagem direciona para a página \'Meus cursos\'. No entanto, você também pode direcionar para a página \'Painel\', especialmente se tiver desativado a página \'Meus cursos\' na navegação primária.';
// ... Section: Navigation.
$string['navigationheading'] = 'Navegação';
// ... ... Setting: Back to top button.
$string['backtotop'] = 'Voltar ao topo';
$string['backtotopbuttonsetting'] = 'Botão de voltar ao topo';
$string['backtotopbuttonsetting_desc'] = 'Com esta configuração, um botão de voltar ao topo aparecerá no canto inferior direito da página assim que o usuário rolar para baixo. Um botão como este já existia no Boost no Moodle até o Moodle 3.11, mas foi removido no 4.0. Com o Boost Union, você pode trazê-lo de volta.';
// ... ... Setting: Scroll-spy
$string['scrollspysetting'] = 'Rastreamento de rolagem (Scroll-spy)';
$string['scrollspysetting_desc'] = 'Com esta configuração, ao ativar e desativar o modo de edição, a posição de rolagem na qual o usuário estava ao realizar a alternância é preservada.';
// ... ... Setting: Activity & section navigation
$string['activitynavigationsetting'] = 'Elementos de navegação de atividade e seção';
$string['activitynavigationsetting_desc'] = 'Com esta configuração, os elementos para ir para a atividade/recurso anterior e seguinte, bem como o menu suspenso para saltar para uma atividade/recurso específico, são exibidos. Além disso, dentro de cursos que usam o modo \'uma seção por página\', elementos semelhantes para a seção anterior e seguinte também são exibidos. Elementos de interface como este já existiam no Boost no Moodle até o Moodle 3.11, mas foram removidos no 4.0. Com o Boost Union, você pode trazê-los de volta.';

// Settings: Blocks tab.
$string['blockstab'] = 'Blocos';
// ... Section: General blocks.
$string['blocksgeneralheading'] = 'Blocos gerais';
// ... Section: Block regions.
$string['blockregionsheading'] = 'Regiões de blocos adicionais';
$string['blockregionsheading_desc'] = '<p>O Boost Union fornece um grande número de regiões de blocos adicionais que podem ser usadas para adicionar e exibir blocos em toda a página do Moodle:</p>
<ul><li>As <em>Regiões de blocos externas (Outside)</em> são colocadas nos quatro lados da página do Moodle. Elas podem ser usadas para mostrar blocos que acompanham a página, mas não pertencem diretamente ao conteúdo principal.</li>
<li>A <em>Região de blocos do cabeçalho (Header)</em> é colocada entre a área externa superior e a área de conteúdo principal. Ela pode ser usada para mostrar um bloco como informação de cabeçalho do curso.</li>
<li>As <em>Regiões de blocos de conteúdo (Content)</em> são colocadas diretamente acima e abaixo do conteúdo principal. Elas podem ser usadas para adicionar blocos ao fluxo de conteúdo do curso.</li>
<li>As <em>Regiões de blocos do rodapé (Footer)</em> são colocadas na parte inferior da página entre a área externa inferior e a nota de rodapé. Você tem três regiões de rodapé disponíveis para construir colunas, se necessário.</li>
<li>A <em>Região de blocos fora da tela (Off-canvas)</em> é especial, pois paira sobre toda a página do Moodle como uma gaveta lateral. A gaveta é aberta pelo ícone de 9 pontos no canto direito da barra de navegação. Você tem três regiões off-canvas disponíveis para construir colunas, se necessário.</li></ul>
<p>Observações:</p>
<ul><li>Por padrão, todas as regiões de blocos adicionais estão desativadas. Ative as regiões de blocos específicas nos layouts de página específicos de acordo com suas necessidades. Tente ser o mais focado possível – muitas regiões de blocos podem sobrecarregar os usuários finais.</li>
<li>Assim que uma região de blocos adicional é ativada, ela fica visível para todos os usuários autenticados, bem como usuários convidados, e editável por professores e gerentes (dependendo do fato de o usuário ter permissão para editar a página, é claro). Mas também existem as permissões theme/boost_union:viewregion* e theme/boost_union:editregion* que permitem ajustar o uso de cada região de acordo com suas necessidades.</li>
<li>As regiões Externa (esquerda), Externa (direita), Conteúdo (superior), Conteúdo (inferior) e Cabeçalho não estão disponíveis para todos os layouts de página.</li></ul>';
$string['blockregionsheading_guestrole'] = '<strong>Atenção!</strong><br />Em instalações do Boost Union que foram atualizadas de uma versão anterior ao Boost Union v5.0, as regiões de blocos ainda não estão visíveis para os usuários convidados por padrão, pois esses padrões de visibilidade foram alterados no Boost Union v5.0. Você pode corrigir automaticamente os padrões (e, com isso, tornar as regiões de blocos visíveis para convidados) ou manter sua configuração local de visibilidade como está (divergindo do texto explicativo acima).';
$string['blockregionsheading_guestrole_fix'] = 'Corrigir o papel de visitante para usar os novos padrões';
$string['blockregionsheading_guestrole_fixed'] = 'O papel de visitante agora usa os novos padrões e a notificação na página de configurações será removida.';
$string['blockregionsheading_guestrole_keep'] = 'Manter o papel de visitante como está';
$string['blockregionsheading_guestrole_kept'] = 'O papel de visitante será mantido como está e a notificação na página de configurações será removida.';
$string['error:infobannerdismissnonotvalidnotset'] = 'Esta instância do Boost Union não foi atualizada de uma versão anterior ao Boost Union v5.0 ou os novos padrões do papel de visitante já foram tratados. Não há nada a fazer aqui.';
$string['region-outside-left'] = 'Externo (esquerda)';
$string['region-outside-top'] = 'Externo (topo)';
$string['region-outside-bottom'] = 'Externo (base)';
$string['region-outside-right'] = 'Externo (direita)';
$string['region-content-upper'] = 'Conteúdo (superior)';
$string['region-content-lower'] = 'Conteúdo (inferior)';
$string['region-footer-left'] = 'Rodapé (esquerda)';
$string['region-footer-right'] = 'Rodapé (direita)';
$string['region-footer-center'] = 'Rodapé (centro)';
$string['region-header'] = 'Cabeçalho';
$string['region-offcanvas-left'] = 'Off-canvas (esquerda)';
$string['region-offcanvas-right'] = 'Off-canvas (direita)';
$string['region-offcanvas-center'] = 'Off-canvas (centro)';
$string['closeoffcanvas'] = 'Fechar gaveta Off-canvas';
$string['openoffcanvas'] = 'Abrir gaveta Off-canvas';
// ... ... Setting: Block regions for 'x' layout.
$string['blockregionsforlayout'] = 'Regiões de blocos adicionais para o layout \'{$a}\'';
$string['blockregionsforlayout_desc'] = 'Com esta configuração, você pode habilitar regiões de blocos adicionais para o layout \'{$a}\'.';
$string['blockregionsstickyonly'] = 'Observação: Este layout de página é limitado pelo núcleo do Moodle de modo que os blocos não podem ser adicionados diretamente na página. No entanto, assim que você habilitar uma região de blocos aqui, os <a href="{$a}" target="_blank">blocos fixos globais do site</a> ainda serão exibidos neste layout de página.';
// ... Section: Block Manager.
$string['blockmanagerheading'] = 'Gerenciador de Blocos';
$string['blockmanagerheading_desc'] = 'O Boost Union pode usar sua própria classe gerenciadora de blocos para realizar recursos avançados de gerenciamento de blocos. No entanto, isso traz um pequeno risco, já que o gerenciador de blocos é uma parte central do Moodle. Portanto, ative as seguintes configurações apenas se realmente precisar delas.';
// ... ... Setting: Harden block regions.
$string['hardenblockregions'] = 'Proteger rigorosamente regiões de blocos';
$string['hardenblockregions_desc'] = 'Quando desativado, o Boost Union simplesmente ocultará os controles de bloco em determinadas regiões para usuários que não têm permissão para editar essa região de bloco. No entanto, esta é apenas uma proteção parcial: os usuários ainda podem mover blocos existentes para regiões não editáveis dentro da interface de edição de blocos ou via arrastar e soltar. Assim que esta configuração é ativada, o Boost Union usa sua própria classe gerenciadora de blocos para proteger as regiões de blocos de serem editadas por usuários sem a permissão necessária. Isso ainda pode não ser uma proteção 100%, mas comparado à forma flexível como o núcleo do Moodle protege as regiões de blocos, evita várias maneiras conhecidas de editar regiões restritas sem a permissão exigida.';
$string['blockactionnotallowed_add'] = 'Adicionar bloco à região de blocos {$a}';
$string['blockactionnotallowed_configure'] = 'Configurar bloco na região de blocos {$a}';
$string['blockactionnotallowed_move'] = 'Mover bloco para a região de blocos {$a}';
// ... Section: Outside regions.
$string['outsideregionsheading'] = 'Regiões externas (Outside)';
$string['outsideregionsheading_desc'] = 'As regiões externas podem não apenas ser ativadas com as configurações de layout acima, mas sua aparência também pode ser personalizada.';
// ... ... Setting: Block region width for Outside (left) region.
$string['blockregionoutsideleftwidth'] = 'Largura da região de blocos para \'Externo (esquerda)\'';
$string['blockregionoutsideleftwidth_desc'] = 'Com esta configuração, você pode definir a largura da região de blocos \'Externo (esquerda)\' que é exibida no lado esquerdo da área de conteúdo principal. Por padrão, o Boost Union usa uma largura de 300px. Você pode inserir outros valores em pixels como 200px, valores percentuais como 10% ou valores em viewport como 10vw.';
// ... ... Setting: Block region width for Outside (right) region.
$string['blockregionoutsiderightwidth'] = 'Largura da região de blocos para \'Externo (direita)\'';
$string['blockregionoutsiderightwidth_desc'] = 'Com esta configuração, você pode definir a largura da região de blocos \'Externo (direita)\' que é exibida no lado direito da área de conteúdo principal. Por padrão, o Boost Union usa uma largura de 300px. Você pode inserir outros valores em pixels como 200px, valores percentuais como 10% ou valores em viewport como 10vw.';
// ... ... Setting: Block region width for Outside (top) region.
$string['blockregionoutsidetopwidth'] = 'Largura da região de blocos para \'Externo (topo)\'';
$string['blockregionoutsidetopwidth_desc'] = 'Com esta configuração, você pode definir a largura da região de blocos \'Externo (topo)\' que é exibida no topo da página. Você pode escolher entre largura total, largura do conteúdo do curso e largura hero.';
$string['outsideregionswidthfullwidth'] = 'Largura total';
$string['outsideregionswidthcoursecontentwidth'] = 'Largura do conteúdo do curso';
$string['outsideregionswidthherowidth'] = 'Largura Hero';
// ... ... Setting: Block region width for Outside (bottom) region.
$string['blockregionoutsidebottomwidth'] = 'Largura da região de blocos para \'Externo (base)\'';
$string['blockregionoutsidebottomwidth_desc'] = 'Com esta configuração, você pode definir a largura da região de blocos \'Externo (base)\' que é exibida abaixo do conteúdo principal. Você pode escolher entre largura total, largura do conteúdo do curso e largura hero.';
// ... Section: Footer regions.
$string['footerregionsheading'] = 'Regiões do rodapé';
$string['footerregionsheading_desc'] = 'As regiões do rodapé podem não apenas ser ativadas com as configurações de layout acima, mas sua aparência também pode ser personalizada.';
// ... ... Setting: Block region width for Footer region.
$string['blockregionfooterwidth'] = 'Largura da região de blocos para \'Rodapé\'';
$string['blockregionfooterwidth_desc'] = 'Com esta configuração, você pode definir a largura da região de blocos do \'Rodapé\'. Você pode escolher entre largura total, largura do conteúdo do curso e largura hero.';
// ... ... Setting: Outside regions horizontal placement.
$string['outsideregionsplacement'] = 'Posicionamento horizontal das regiões externas';
$string['outsideregionsplacement_desc'] = 'Com esta configuração, você pode controlar se, em telas maiores, as regiões de blocos \'Externo (esquerda)\' e \'Externo (direita)\' devem ser posicionadas próximas à área de conteúdo principal ou mais próximas das bordas da janela.';
$string['outsideregionsplacementnextmaincontent'] = 'Exibir regiões \'Externo (esquerda)\' e \'Externo (direita)\' próximas à área de conteúdo principal';
$string['outsideregionsplacementnearwindowedges'] = 'Exibir regiões \'Externo (esquerda)\' e \'Externo (direita)\' próximas às bordas da janela';
// ... ... Setting: Outside regions vertical alignment.
$string['outsideregionsverticalalignment'] = 'Alinhamento vertical das regiões externas';
$string['outsideregionsverticalalignment_desc'] = 'Com esta configuração, você pode controlar se, em telas maiores, as regiões de blocos \'Externo (esquerda)\' e \'Externo (direita)\' devem ser alinhadas verticalmente com o conteúdo da página ou não.';
$string['outsideregionsverticalaligndefault'] = 'Nenhum';
$string['outsideregionsverticalalignpagecontent'] = 'Alinhar regiões \'Externo (esquerda)\' e \'Externo (direita)\' verticalmente com o conteúdo da página';
// ... ... Setting: Outside regions wrapping.
$string['outsideregionswrap'] = 'Ajuste de quebra das regiões externas';
$string['outsideregionswrap_desc'] = 'Com esta configuração, você pode controlar como, em telas menores, as regiões de blocos \'Externo (esquerda)\' e \'Externo (direita)\' devem quebrar em relação à área de conteúdo principal.';
$string['outsideregionswrap_abovebelow'] = 'Quebrar regiões externas acima e abaixo do conteúdo principal';
$string['outsideregionswrap_bothbelow'] = 'Quebrar ambas as regiões externas abaixo do conteúdo principal';
// ... Section: Site home right-hand block drawer behaviour.
$string['sitehomerighthandblockdrawerbehaviour'] = 'Comportamento da gaveta de blocos direita na página inicial do site';
// ... ... Setting: Show right-hand block drawer of site home on visit.
$string['showsitehomerighthandblockdraweronvisitsetting'] = 'Exibir gaveta de blocos direita da página inicial ao visitar';
$string['showsitehomerighthandblockdraweronvisitsetting_desc'] = 'Com esta configuração, a gaveta de blocos direita da página inicial do site será exibida em seu estado expandido por padrão. Isso se aplica apenas a usuários que não estão conectados e não sobrescreve o estado de alternância de cada usuário individual.';
// ... ... Setting: Show right-hand block drawer of site home on first login.
$string['showsitehomerighthandblockdraweronfirstloginsetting'] = 'Exibir gaveta de blocos direita da página inicial no primeiro login';
$string['showsitehomerighthandblockdraweronfirstloginsetting_desc'] = 'Com esta configuração, a gaveta de blocos direita da página inicial do site será exibida em seu estado expandido por padrão. Isso se aplica apenas a usuários que fazem login pela primeira vez e não sobrescreve o estado de alternância de cada usuário individual.';
// ... ... Setting: Show right-hand block drawer of site home on guest login.
$string['showsitehomerighthandblockdraweronguestloginsetting'] = 'Exibir gaveta de blocos direita da página inicial no login como convidado';
$string['showsitehomerighthandblockdraweronguestloginsetting_desc'] = 'Com esta configuração, a gaveta de blocos direita da página inicial do site será exibida em seu estado expandido por padrão. Isso se aplica apenas a usuários que fazem login como convidados.';

// Settings: Course tab.
// The tab label string already exists above.
// ... Section: Sections.
$string['sectionsheading'] = 'Seções';
$string['sectionsnosettingsnotice'] = 'Este curso está configurado com o layout de curso "Mostrar uma seção por página". As configurações de aparência de seção afetam apenas cursos que usam o layout "Mostrar todas as seções em uma página", portanto, não há nada a configurar aqui.';
$string['sectionappearance_descnote'] = 'Observações:<ul><li>Esta configuração afeta apenas cursos que usam o formato de curso "Tópicos" ou "Semanal" nativos do Moodle. Todos os outros formatos de curso de terceiros mantêm seu comportamento padrão.</li><li>Esta configuração afeta apenas cursos executados no modo "Mostrar todas as seções em uma página". Cursos executados no modo "Mostrar uma seção por página", bem como as páginas de seção individual em todos os cursos, mantêm seu comportamento padrão.</li><li>Se uma seção estiver configurada para ser exibida recolhida por padrão, ela será apresentada recolhida a cada carregamento de página devido a limitações técnicas no núcleo do Moodle, independentemente de o usuário tê-la expandido em uma visita anterior.</li>{$a}<li>Os elementos de recolhimento das seções afetadas são ocultados com CSS puro. Isso é necessário pois, caso contrário, se os elementos fossem totalmente removidos da página pelo Boost Union, haveria o risco de que funcionalidades existentes do Moodle pudessem quebrar.</li></ul>';
$string['sectionappearancecollapsibleexpanded'] = 'Exibir {$a} com recolhimento, expandido por padrão';
$string['sectionappearancecollapsiblecollapsed'] = 'Exibir {$a} com recolhimento, recolhido por padrão';
$string['sectionappearancenotcollapsible'] = 'Exibir {$a} sem funcionalidade de recolhimento';
$string['sectionappearancehidden'] = 'Ocultar {$a} totalmente';
// ... ... Setting: Appearance of section 0.
$string['sectionzeroappearance'] = 'Aparência da seção 0';
$string['sectionzeroappearance_desc'] = 'Com esta configuração, você controla a aparência da seção 0 (a seção geral) na página principal do curso. Por padrão, o Moodle exibe a seção 0 como uma seção recolhível inicialmente expandida. Com esta configuração, você pode decidir exibir a seção 0 recolhida por padrão, exibi-la sem recurso de recolhimento ou ocultá-la totalmente.';
$string['sectionzeroappearance_help'] = 'A aparência da seção 0 (a seção geral) na página principal do curso.';
$string['sectionzerosubject'] = 'seção 0';
$string['sectionzeroappearance_deschiddennote'] = '<li>Se a seção 0 estiver configurada para ser totalmente ocultada, toda a seção também será ocultada com CSS puro e reaparecerá assim que o professor alternar para o modo de edição (pois, caso contrário, seu conteúdo não poderia mais ser editado).</li>';
// ... ... Setting: Appearance of section 0 exclusion list.
$string['sectionzeroappearanceexclusionlist'] = 'Lista de exclusão da aparência da seção 0';
$string['sectionzeroappearanceexclusionlist_desc'] = 'Com esta configuração, você pode excluir aparências específicas da seção 0 de ficarem disponíveis para sobreposições no curso. As opções selecionadas não aparecerão nas configurações do curso para os professores escolherem, mas o administrador ainda poderá usá-las globalmente. Isso permite restringir quais aparências estão disponíveis para os editores de curso, mantendo o controle administrativo sobre a configuração global. Observe que a aparência da seção 0 selecionada pelo administrador acima nunca será excluída das configurações do curso, mesmo se você marcá-la aqui.';
// ... ... Setting: Appearance of sections ≥ 1.
$string['sectiononeplusappearance'] = 'Aparência das seções ≥ 1';
$string['sectiononeplusappearance_desc'] = 'Com esta configuração, você controla a aparência de todas as seções exceto a seção 0 (ou seja, seções 1 em diante) na página principal do curso. Por padrão, o Moodle exibe essas seções como seções recolhíveis inicialmente expandidas. Com esta configuração, você pode decidir exibi-las recolhidas por padrão ou exibi-las sem qualquer funcionalidade de recolhimento.';
$string['sectiononeplusappearance_help'] = 'A aparência das seções ≥ 1 (todas as seções exceto a seção geral) na página principal do curso.';
$string['sectiononeplussubject'] = 'seções ≥ 1';

// Settings: Page layouts tab.
$string['pagelayoutstab'] = 'Layouts de página';
// ... Section: tool_policy heading.
$string['policyheading'] = 'Políticas';
// ... ... Setting: Navigation on policy overview page.
$string['policyoverviewnavigationsetting'] = 'Exibir navegação na página de visão geral das políticas';
$string['policyoverviewnavigationsetting_desc'] = 'Por padrão, a <a href="{$a->url}">página de visão geral das políticas (fornecida pelo tool_policy)</a> não exibe menu de navegação ou rodapé. Com esta configuração, você pode exibir a navegação primária e o rodapé nessa página.';

// Settings: Links tab.
$string['linkstab'] = 'Links';
// ... Section: Special links markup.
$string['speciallinksmarkupheading'] = 'Marcação especial de links';
// ... ... Setting: Mark external links.
$string['markexternallinkssetting'] = 'Marcar links externos';
$string['markexternallinkssetting_desc'] = 'Adiciona um ícone de "link externo" após links externos (que direcionam o usuário para um destino fora do Moodle).';
// ... ... Setting: Mark external links scope.
$string['markexternallinksscopesetting'] = 'Escopo da marcação de links externos';
$string['markexternallinksscopesetting_desc'] = 'Com esta configuração, você controla o escopo onde o Boost Union deve marcar links externos. Por padrão, o Boost Union marca links externos em toda a página do Moodle e faz o melhor para cobrir casos especiais onde adicionar o ícone não faz sentido. No entanto, você também pode limitar o escopo para melhor evitar esses casos.';
$string['marklinksscopesetting_wholepage'] = 'Em toda a página';
$string['marklinksscopesetting_coursemain'] = 'Apenas na área de conteúdo principal das páginas de curso';
// ... ... Setting: Mark mailto links.
$string['markmailtolinkssetting'] = 'Marcar links de e-mail (mailto)';
$string['markmailtolinkssetting_desc'] = 'Adiciona um ícone de "envelope" na frente de links mailto:.';
// ... ... Setting: Mark mailto links scope.
$string['markmailtolinksscopesetting'] = 'Escopo da marcação de links mailto';
$string['markmailtolinksscopesetting_desc'] = 'Com esta configuração, você controla o escopo onde o Boost Union deve marcar links mailto. Por padrão, o Boost Union marca links mailto em toda a página do Moodle. No entanto, você também pode limitar o escopo para evitar casos especiais.';
// ... ... Setting: Mark broken links.
$string['markbrokenlinkssetting'] = 'Marcar links quebrados';
$string['markbrokenlinkssetting_desc'] = 'Adiciona um ícone de "corrente quebrada" na frente de links quebrados (que levam a arquivos de rascunho enviados que não foram processados corretamente) e marca o link com a cor do Bootstrap para "perigo". Ao contrário das configurações "Marcar links externos" e "Marcar links mailto", não há possibilidade de limitar o escopo desta configuração, pois marcar links quebrados é um indicador de que algo está quebrado e precisa ser corrigido manualmente.';

// Settings: Misc tab.
$string['misctab'] = 'Diversos';
// ... Section: JavaScript.
$string['javascriptheading'] = 'JavaScript';
// ... ... Setting: JavaScript disabled hint.
$string['javascriptdisabledhint'] = 'Aviso de JavaScript desativado';
$string['javascriptdisabledhint_desc'] = 'Com esta configuração, um aviso aparecerá no topo da página do Moodle se o JavaScript não estiver ativado. Isso é particularmente útil, pois vários recursos do Moodle não funcionam sem JavaScript.';
$string['javascriptdisabledhinttext'] = 'O JavaScript está desativado no seu navegador.<br />Muitos recursos do Moodle não poderão ser usados ou parecerão quebrados.<br />Por favor, ative o JavaScript para aproveitar a experiência completa do Moodle.';
$string['additionalhtmlheading'] = 'HTML adicional';
$string['additionalhtmlfooterfilterssetting'] = 'Processar o HTML adicional do rodapé com os filtros';
$string['additionalhtmlfooterfilterssetting_desc'] = 'Com esta configuração, você pode fazer com que o conteúdo da configuração do núcleo do Moodle \'Antes do fechamento de BODY\' na <a href="{$a->additionalhtmlurl}">página de configurações de HTML adicional</a> seja processado pelos filtros de texto do Moodle antes de ser adicionado à página.<br />Apesar do nome desta configuração, o conteúdo não é apenas adicionado de forma invisível ao final da página: ele é exibido no final do popover do rodapé (aberto pelo ícone de ponto de interrogação) tanto no Boost Union quanto no Boost do núcleo. Por isso, você pode usar esta configuração para exibir algum conteúdo visível aos seus usuários ali, como um texto curto ou uma lista de links. Se você ativar esta configuração, pode, por exemplo, usar o filtro de conteúdo multi-idioma para exibir esse conteúdo no idioma atual do usuário.<br />Mas, antes de ativar esta configuração, considere que existe uma forma muito melhor de exibir conteúdo visível no popover do rodapé: as configurações \'Conteúdo adicional no início do popover do rodapé\' e \'Conteúdo adicional no final do popover do rodapé\' na <a href="{$a->footerurl}">aba de configurações do rodapé</a> existem exatamente para isso. O conteúdo delas é exibido em seções separadas do popover do rodapé e é processado com os filtros de texto do Moodle de qualquer forma, sem mexer no código HTML e JavaScript bruto da configuração \'Antes do fechamento de BODY\'.<br />Se ainda assim quiser ativar esta configuração, saiba que o núcleo do Moodle processou esse conteúdo com os filtros de texto temporariamente em algumas versões do Moodle, mas removeu esse processamento novamente por causa de problemas. Por isso, esteja ciente das consequências: todos os filtros de texto ativados no seu site processarão o conteúdo inteiro, e não apenas o filtro de conteúdo multi-idioma. Como a configuração \'Antes do fechamento de BODY\' se destina principalmente a código HTML e JavaScript bruto, como código de análise ou de rastreamento, os filtros podem modificar esse código de forma inesperada e quebrá-lo. Por isso, ative esta configuração apenas se realmente precisar dela e teste bem o conteúdo do seu HTML adicional do rodapé depois.';

// Settings: Content page.
$string['configtitlecontent'] = 'Conteúdo';

// Settings: Footer tab.
$string['footertab'] = 'Rodapé';
// ... Section: Footnote.
$string['footnoteheading'] = 'Nota de rodapé';
// ... ... Setting: Footnote.
$string['footnotesetting'] = 'Nota de rodapé';
$string['footnotesetting_desc'] = 'Tudo o que você adicionar a esta área de texto será exibido no final de uma página, no rodapé (não no rodapé flutuante) em todas as páginas que usam os layouts "drawers", "columns2" ou "login". O conteúdo desta área pode ser, por exemplo, os direitos autorais, os termos de uso ou o nome da sua organização. <br/> Se quiser remover a nota de rodapé novamente, basta esvaziar a área de texto.';
// ... ... Setting: Page layouts for footnote.
$string['footnotelayouts'] = 'Layouts de página para a nota de rodapé';
$string['footnotelayouts_desc'] = 'Com esta configuração, você pode controlar em quais layouts de página a nota de rodapé é exibida. Se nenhum layout for selecionado, a nota de rodapé não será exibida em nenhum layout.';
$string['footnotehideonprint'] = 'Ocultar a nota de rodapé na impressão';
$string['footnotehideonprint_desc'] = 'Com esta configuração, você pode ocultar a nota de rodapé quando uma página é impressa. Isso pode ser útil se a nota de rodapé for bem grande ou se tiver apenas links que não ajudam no papel. A nota de rodapé continua sendo exibida na tela normalmente.';
// ... Section: Footer.
$string['footerheading'] = 'Rodapé';
// ... ... Setting: Enable footer.
$string['enablefooterbutton'] = 'Habilitar botão de rodapé';
$string['enablefooterbutton_desc'] = 'Por "rodapé", entende-se o círculo que contém o ponto de interrogação na parte inferior da página.<br />Ao clicar, o usuário vê um painel sobreposto. Dependendo da configuração do site, o Moodle exibe vários links (como "Documentação para esta página" ou "Resumo da retenção de dados") neste painel.<br />Com esta configuração, você pode controlar se deseja exibir ou suprimir o botão de rodapé na parte inferior da página.';
$string['enablefooterbutton_note'] = 'Atenção: O conteúdo da <a href="{$a->url}">configuração do núcleo do Moodle additionalhtmlfooter</a> é exibido dentro do rodapé por padrão. Mas se você selecionar "Ocultar em todos os dispositivos" aqui para ocultar o rodapé inteiramente, o conteúdo do additionalhtmlfooter não seria mais exibido em nenhum lugar. Para superar essa limitação, o Boost Union moverá o conteúdo do additionalhtmlfooter para ser exibido bem no final da página neste caso.';
$string['enablefooterbuttonboth'] = 'Habilitar no desktop, tablet e celular';
$string['enablefooterbuttondesktop'] = 'Habilitar apenas no desktop e tablet, ocultar no celular (inalterado como apresentado pelo núcleo do Moodle)';
$string['enablefooterbuttonmobile'] = 'Habilitar apenas no celular, ocultar no desktop e tablet';
$string['enablefooterbuttonhidden'] = 'Ocultar em todos os dispositivos';
// ... ... Setting: Suppress icons in front of the footer links.
$string['footersuppressiconssetting'] = 'Suprimir ícones na frente dos links do rodapé';
$string['footersuppressiconssetting_desc'] = 'Com esta configuração, você pode suprimir totalmente os ícones na frente dos links do rodapé. \'Documentação para esta página\' tem um ícone de livro, \'Serviços e suporte\' uma boia de salvamento, etc.';
// ... ... Setting: Suppress 'Chat to course participants' link.
$string['footersuppresschatsetting'] = 'Suprimir link \'Conversar com os participantes do curso\'';
$string['footersuppresschatsetting_desc'] = 'Com esta configuração, você pode suprimir totalmente o link \'Conversar com os participantes do curso\' no rodapé. Caso contrário, este link apareceria nos cursos assim que uma sala de comunicação fosse adicionada nas configurações do curso.';
// ... ... Setting: Suppress 'Documentation for this page' link.
$string['footersuppresshelpsetting'] = 'Suprimir link \'Documentação para esta página\'';
$string['footersuppresshelpsetting_desc'] = 'Com esta configuração, você pode suprimir totalmente o link \'Documentação para esta página\' no rodapé. Caso contrário, este link apareceria se um <a href="{$a->url}">endereço raiz do Moodle Docs</a> estivesse configurado.';
// ... ... Setting: Suppress 'Services and support' link.
$string['footersuppressservicessetting'] = 'Suprimir link \'Serviços e suporte\'';
$string['footersuppressservicessetting_desc'] = 'Com esta configuração, você pode suprimir totalmente o link \'Serviços e suporte\' no rodapé. Caso contrário, este link mostraria o <a href="{$a->url}">link de Serviços e suporte</a> para administradores.';
// ... ... Setting: Suppress 'Contact site support' link.
$string['footersuppresscontactsetting'] = 'Suprimir link \'Contatar suporte do site\'';
$string['footersuppresscontactsetting_desc'] = 'Com esta configuração, você pode suprimir totalmente o link \'Contatar suporte do site\' no rodapé. Caso contrário, este link apareceria se o <a href="{$a->url}">link de Contato com o suporte do site</a> estivesse configurado.';
// ... ... Setting: Suppress Login info.
$string['footersuppresslogininfosetting'] = 'Suprimir informações de login';
$string['footersuppresslogininfosetting_desc'] = 'Com esta configuração, você pode suprimir totalmente as informações de login no rodapé. Caso contrário, essas informações mostrariam links para o perfil do usuário e para a página de encerramento da sessão (sair).';
// ... ... Setting: Suppress 'Reset user tour on this page' link.
$string['footersuppressusertoursetting'] = 'Suprimir link \'Redefinir tour do usuário nesta página\'';
$string['footersuppressusertoursetting_desc'] = 'Com esta configuração, você pode suprimir totalmente o link \'Redefinir tour do usuário nesta página\' no rodapé. Caso contrário, este link ofereceria a possibilidade de reiniciar um tour de usuário em uma página específica.';
// ... ... Setting: Suppress telemetry trace ID link.
$string['footersuppresstelemetrytraceidsetting'] = 'Suprimir link de ID de rastreamento de telemetria';
$string['footersuppresstelemetrytraceidsetting_desc'] = 'Com esta configuração, você pode suprimir totalmente o link de ID de rastreamento de telemetria no rodapé. Isso apenas suprimirá a exibição visual e não impedirá a geração do ID de rastreamento de telemetria.';
// ... ... Setting: Suppress theme switcher links.
$string['footersuppressthemeswitchsetting'] = 'Suprimir links de troca de tema';
$string['footersuppressthemeswitchsetting_desc'] = 'Com esta configuração, você pode suprimir totalmente os links de troca de tema no rodapé. O sistema subjacente para temas específicos de dispositivo foi removido no Moodle 4.3, mas as rotinas de exibição ainda existem, portanto é melhor prevenir do que remediar.';
// ... ... Setting: Suppress 'Powered by Moodle' link.
$string['footersuppresspoweredsetting'] = 'Suprimir link \'Desenvolvido por Moodle\'';
$string['footersuppresspoweredsetting_desc'] = 'Com esta configuração, você pode suprimir totalmente o link \'Desenvolvido por Moodle\' (Powered by Moodle) no rodapé. Caso contrário, este link mostraria a informação de que este site está executando o Moodle e forneceria um link para o Moodle HQ.';
// ... ... Setting: Suppress footer output by core components.
$string['footersuppressstandardfootercore'] = 'Suprimir exibição de rodapé pelo componente principal \'{$a}\'';
$string['footersuppressstandardfootercore_desc'] = 'Com esta configuração, você pode suprimir totalmente a saída de rodapé do componente principal \'{$a}\'. Os componentes principais podem adicionar conteúdo adicional ao rodapé implementando um gancho (hook) ou função específica. Este componente implementou esse gancho/função e pode adicionar conteúdo ao rodapé em determinadas circunstâncias.';
// ... ... Setting: Suppress footer output by plugins.
$string['footersuppressstandardfooter'] = 'Suprimir exibição de rodapé pelo plugin \'{$a}\'';
$string['footersuppressstandardfooter_desc'] = 'Com esta configuração, você pode suprimir totalmente a saída de rodapé pelo plugin \'{$a}\'. Os plugins (mesmo aqueles fornecidos com o núcleo do Moodle, mas tecnicamente plugins) podem adicionar conteúdo ao rodapé implementando um gancho (hook) ou função específica. Este plugin implementou esse gancho/função e pode adicionar conteúdo ao rodapé em determinadas circunstâncias.<br />Atenção: Devido à maneira como o recurso de supressão é implementado, a configuração pode não ter efeito antes do segundo carregamento de página após salvar.';
$string['footersuppressstandardfooter_configoverride_desc'] = 'A saída de rodapé pelo plugin \'{$a}\' já está suprimida via <code>$CFG->hooks_callback_overrides</code> em seu arquivo <code>config.php</code>. Para tornar esta configuração configurável aqui, você precisa remover sua substituição no arquivo <code>config.php</code>.';
$string['footerpopovercontentstartsetting'] = 'Conteúdo adicional no início do popover do rodapé';
$string['footerpopovercontentendsetting'] = 'Conteúdo adicional no final do popover do rodapé';
$string['footerpopovercontentsetting_desc'] = 'Tudo o que você adicionar a esta área de texto será exibido em uma seção separada {$a} todos os outros links e informações no popover do rodapé. Você pode usar esta configuração para adicionar qualquer conteúdo ao popover do rodapé, como um texto curto ou uma lista de links. O conteúdo é processado com os filtros de texto do Moodle, ou seja, você pode, por exemplo, usar o filtro de conteúdo multi-idioma para exibir o conteúdo no idioma atual do usuário.';
$string['footerpopovercontentsetting_above'] = 'acima de';
$string['footerpopovercontentsetting_below'] = 'abaixo de';

// Settings: Static pages tab.
$string['staticpagestab'] = 'Páginas estáticas';
// ... Section: About us.
$string['aboutusheading'] = 'Sobre nós';
// ... ... Setting: Enable about us page.
$string['enableaboutussetting'] = 'Habilitar página sobre nós';
$string['aboutusdisabled'] = 'A página sobre nós está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: About us content.
$string['aboutuscontentsetting'] = 'Conteúdo da página sobre nós';
$string['aboutuscontentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido na página sobre nós.';
// ... ... Setting: About us page title.
$string['aboutuspagetitledefault'] = 'Sobre nós';
$string['aboutuspagetitlesetting'] = 'Título da página sobre nós';
$string['aboutuspagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página sobre nós. Este texto também será usado como texto do link para a página sobre nós se você configurar \'Posição do link da página sobre nós\' adequadamente.';
// ... ... Setting: About us link position.
$string['aboutuslinkpositionnone'] = 'Não exibir automaticamente um link para a página sobre nós';
$string['aboutuslinkpositionfootnote'] = 'Adicionar um link para a página sobre nós na nota de rodapé';
$string['aboutuslinkpositionfooter'] = 'Adicionar um link para a página sobre nós no ícone de rodapé (ponto de interrogação)';
$string['aboutuslinkpositionboth'] = 'Adicionar um link para a página sobre nós na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['aboutuslinkpositionsetting'] = 'Posição do link da página sobre nós';
$string['aboutuslinkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página sobre nós deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// ... Section: Offers.
$string['offersheading'] = 'Ofertas';
// ... ... Setting: Enable offers page.
$string['enableofferssetting'] = 'Habilitar página de ofertas';
$string['offersdisabled'] = 'A página de ofertas está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: Offers content.
$string['offerscontentsetting'] = 'Conteúdo da página de ofertas';
$string['offerscontentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido na página de ofertas.';
// ... ... Setting: Offers page title.
$string['offerspagetitledefault'] = 'Ofertas';
$string['offerspagetitlesetting'] = 'Título da página de ofertas';
$string['offerspagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página de ofertas. Este texto também será usado como texto do link para a página de ofertas se você configurar \'Posição do link da página de ofertas\' adequadamente.';
// ... ... Setting: Offers link position.
$string['offerslinkpositionnone'] = 'Não exibir automaticamente um link para a página de ofertas';
$string['offerslinkpositionfootnote'] = 'Adicionar um link para a página de ofertas na nota de rodapé';
$string['offerslinkpositionfooter'] = 'Adicionar um link para a página de ofertas no ícone de rodapé (ponto de interrogação)';
$string['offerslinkpositionboth'] = 'Adicionar um link para a página de ofertas na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['offerslinkpositionsetting'] = 'Posição do link da página de ofertas';
$string['offerslinkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página de ofertas deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// ... Section: Imprint.
$string['imprintheading'] = 'Aviso legal (Imprint)';
// ... ... Setting: Enable imprint.
$string['enableimprintsetting'] = 'Habilitar página de aviso legal';
$string['imprintdisabled'] = 'A página de aviso legal está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: Imprint content.
$string['imprintcontentsetting'] = 'Conteúdo da página de aviso legal';
$string['imprintcontentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido na página de aviso legal.';
// ... ... Setting: Imprint page title.
$string['imprintpagetitledefault'] = 'Aviso legal';
$string['imprintpagetitlesetting'] = 'Título da página de aviso legal';
$string['imprintpagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página de aviso legal. Este texto também será usado como texto do link para a página de aviso legal se você configurar \'Posição do link da página de aviso legal\' adequadamente.';
// ... ... Setting: Imprint link position.
$string['imprintlinkpositionnone'] = 'Não exibir automaticamente um link para a página de aviso legal';
$string['imprintlinkpositionfootnote'] = 'Adicionar um link para a página de aviso legal na nota de rodapé';
$string['imprintlinkpositionfooter'] = 'Adicionar um link para a página de aviso legal no ícone de rodapé (ponto de interrogação)';
$string['imprintlinkpositionboth'] = 'Adicionar um link para a página de aviso legal na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['imprintlinkpositionsetting'] = 'Posição do link da página de aviso legal';
$string['imprintlinkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página de aviso legal deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// ... Section: Contact page.
$string['contactheading'] = 'Contato';
// ... ... Setting: Enable contact page.
$string['enablecontactsetting'] = 'Habilitar página de contato';
$string['contactdisabled'] = 'A página de contato está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: Contact page content.
$string['contactcontentsetting'] = 'Conteúdo da página de contato';
$string['contactcontentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido em uma página de contato (que não é a mesma que a página nativa \'Contatar suporte do site\' do Moodle).';
// ... ... Setting: Contact page title.
$string['contactpagetitledefault'] = 'Contato';
$string['contactpagetitlesetting'] = 'Título da página de contato';
$string['contactpagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página de contato. Este texto também será usado como texto do link para a página de contato se você configurar \'Posição do link da página de contato\' adequadamente.';
// ... ... Setting: Contact page link position.
$string['contactlinkpositionnone'] = 'Não exibir automaticamente um link para a página de contato';
$string['contactlinkpositionfootnote'] = 'Adicionar um link para a página de contato na nota de rodapé';
$string['contactlinkpositionfooter'] = 'Adicionar um link para a página de contato no ícone de rodapé (ponto de interrogação)';
$string['contactlinkpositionboth'] = 'Adicionar um link para a página de contato na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['contactlinkpositionsetting'] = 'Posição do link da página de contato';
$string['contactlinkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página de contato deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// ... Section: Help page.
$string['helpheading'] = 'Ajuda';
// ... ... Setting: Enable help page.
$string['enablehelpsetting'] = 'Habilitar página de ajuda';
$string['helpdisabled'] = 'A página de ajuda está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: Help page content.
$string['helpcontentsetting'] = 'Conteúdo da página de ajuda';
$string['helpcontentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido em uma página de ajuda.';
// ... ... Setting: Help page title.
$string['helppagetitledefault'] = 'Ajuda';
$string['helppagetitlesetting'] = 'Título da página de ajuda';
$string['helppagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página de ajuda. Este texto também será usado como texto do link para a página de ajuda se você configurar \'Posição do link da página de ajuda\' adequadamente.';
// ... ... Setting: Help page link position.
$string['helplinkpositionnone'] = 'Não exibir automaticamente um link para a página de ajuda';
$string['helplinkpositionfootnote'] = 'Adicionar um link para a página de ajuda na nota de rodapé';
$string['helplinkpositionfooter'] = 'Adicionar um link para a página de ajuda no ícone de rodapé (ponto de interrogação)';
$string['helplinkpositionboth'] = 'Adicionar um link para a página de ajuda na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['helplinkpositionsetting'] = 'Posição do link da página de ajuda';
$string['helplinkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página de ajuda deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// ... Section: Maintenance page.
$string['maintenanceheading'] = 'Manutenção';
// ... ... Setting: Enable maintenance page.
$string['enablemaintenancesetting'] = 'Habilitar página de informações de manutenção';
$string['maintenancedisabled'] = 'A página de informações de manutenção está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: Maintenance page content.
$string['maintenancecontentsetting'] = 'Conteúdo da página de informações de manutenção';
$string['maintenancecontentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido em uma página de informações de manutenção (que não é a mesma que a página nativa de modo de manutenção do Moodle).';
// ... ... Setting: Maintenance page title.
$string['maintenancepagetitledefault'] = 'Manutenção';
$string['maintenancepagetitlesetting'] = 'Título da página de informações de manutenção';
$string['maintenancepagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página de informações de manutenção. Este texto também será usado como texto do link para a página de informações de manutenção se você configurar \'Posição do link da página de informações de manutenção\' adequadamente.';
// ... ... Setting: Maintenance page link position.
$string['maintenancelinkpositionnone'] = 'Não exibir automaticamente um link para a página de informações de manutenção';
$string['maintenancelinkpositionfootnote'] = 'Adicionar um link para a página de informações de manutenção na nota de rodapé';
$string['maintenancelinkpositionfooter'] = 'Adicionar um link para a página de informações de manutenção no ícone de rodapé (ponto de interrogação)';
$string['maintenancelinkpositionboth'] = 'Adicionar um link para a página de informações de manutenção na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['maintenancelinkpositionsetting'] = 'Posição do link da página de informações de manutenção';
$string['maintenancelinkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página de informações de manutenção deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// ... Section: Generic page 1.
$string['page1heading'] = 'Página genérica 1';
// ... ... Setting: Enable generic page 1.
$string['enablepage1setting'] = 'Habilitar página genérica 1';
$string['page1disabled'] = 'A página genérica 1 está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: Generic page 1 content.
$string['page1contentsetting'] = 'Conteúdo da página genérica 1';
$string['page1contentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido na página genérica 1.';
// ... ... Setting: Generic page 1 title.
$string['page1pagetitledefault'] = 'Página genérica 1';
$string['page1pagetitlesetting'] = 'Título da página genérica 1';
$string['page1pagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página genérica 1. Este texto também será usado como texto do link para a página genérica 1 se você configurar \'Posição do link da página genérica 1\' adequadamente.';
// ... ... Setting: Generic page 1 link position.
$string['page1linkpositionnone'] = 'Não exibir automaticamente um link para a página genérica 1';
$string['page1linkpositionfootnote'] = 'Adicionar um link para a página genérica 1 na nota de rodapé';
$string['page1linkpositionfooter'] = 'Adicionar um link para a página genérica 1 no ícone de rodapé (ponto de interrogação)';
$string['page1linkpositionboth'] = 'Adicionar um link para a página genérica 1 na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['page1linkpositionsetting'] = 'Posição do link da página genérica 1';
$string['page1linkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página genérica 1 deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// ... Section: Generic page 2.
$string['page2heading'] = 'Página genérica 2';
// ... ... Setting: Enable generic page 2.
$string['enablepage2setting'] = 'Habilitar página genérica 2';
$string['page2disabled'] = 'A página genérica 2 está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: Generic page 2 content.
$string['page2contentsetting'] = 'Conteúdo da página genérica 2';
$string['page2contentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido na página genérica 2.';
// ... ... Setting: Generic page 2 title.
$string['page2pagetitledefault'] = 'Página genérica 2';
$string['page2pagetitlesetting'] = 'Título da página genérica 2';
$string['page2pagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página genérica 2. Este texto também será usado como texto do link para a página genérica 2 se você configurar \'Posição do link da página genérica 2\' adequadamente.';
// ... ... Setting: Generic page 2 link position.
$string['page2linkpositionnone'] = 'Não exibir automaticamente um link para a página genérica 2';
$string['page2linkpositionfootnote'] = 'Adicionar um link para a página genérica 2 na nota de rodapé';
$string['page2linkpositionfooter'] = 'Adicionar um link para a página genérica 2 no ícone de rodapé (ponto de interrogação)';
$string['page2linkpositionboth'] = 'Adicionar um link para a página genérica 2 na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['page2linkpositionsetting'] = 'Posição do link da página genérica 2';
$string['page2linkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página genérica 2 deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// ... Section: Generic page 3.
$string['page3heading'] = 'Página genérica 3';
// ... ... Setting: Enable generic page 3.
$string['enablepage3setting'] = 'Habilitar página genérica 3';
$string['page3disabled'] = 'A página genérica 3 está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: Generic page 3 content.
$string['page3contentsetting'] = 'Conteúdo da página genérica 3';
$string['page3contentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido na página genérica 3.';
// ... ... Setting: Generic page 3 title.
$string['page3pagetitledefault'] = 'Página genérica 3';
$string['page3pagetitlesetting'] = 'Título da página genérica 3';
$string['page3pagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página genérica 3. Este texto também será usado como texto do link para a página genérica 3 se você configurar \'Posição do link da página genérica 3\' adequadamente.';
// ... ... Setting: Generic page 3 link position.
$string['page3linkpositionnone'] = 'Não exibir automaticamente um link para a página genérica 3';
$string['page3linkpositionfootnote'] = 'Adicionar um link para a página genérica 3 na nota de rodapé';
$string['page3linkpositionfooter'] = 'Adicionar um link para a página genérica 3 no ícone de rodapé (ponto de interrogação)';
$string['page3linkpositionboth'] = 'Adicionar um link para a página genérica 3 na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['page3linkpositionsetting'] = 'Posição do link da página genérica 3';
$string['page3linkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página genérica 3 deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';

// Settings: Info banners tab.
$string['infobannertab'] = 'Banner informativo';
// ... Section: Info banners.
$string['infobannerheading'] = 'Banner informativo {$a->no}';
$string['infobannerpageloginpage'] = 'Página de login';
$string['infobannermodeperpetual'] = 'Permanente';
$string['infobannermodetimebased'] = 'Controlado por tempo';
$string['bootstrapprimarycolor'] = 'Cor primária';
$string['bootstrapsecondarycolor'] = 'Cor secundária';
$string['bootstrapsuccesscolor'] = 'Cor de sucesso';
$string['bootstrapdangercolor'] = 'Cor de perigo';
$string['bootstrapwarningcolor'] = 'Cor de aviso';
$string['bootstrapinfocolor'] = 'Cor informativa';
$string['bootstraplightcolor'] = 'Cor clara';
$string['bootstrapdarkcolor'] = 'Cor escura';
$string['bootstrapnone'] = 'Sem cor Bootstrap';
$string['infobannerclose'] = 'Fechar';
$string['infobannerdismissreset'] = 'Redefinir visibilidade do banner informativo dispensado';
$string['infobannerdismissresetbutton'] = 'Redefinir visibilidade do banner informativo {$a->no}';
$string['infobannerdismissconfirm'] = 'Deseja realmente redefinir a visibilidade do banner informativo {$a->no} e exibi-lo novamente para todos os usuários que o dispensaram?';
$string['infobannerdismisssuccess'] = 'A visibilidade do banner informativo {$a->no} foi redefinida';
$string['infobannerdismissfail'] = 'A redefinição da visibilidade do banner informativo {$a->no} falhou para pelo menos um usuário';
$string['error:infobannerdismissnonotvalid'] = 'O número do banner informativo informado não é válido';
$string['error:infobannerdismissnonotdismissible'] = 'O banner informativo informado não pode ser dispensado';
$string['infobannerenabledsetting'] = 'Habilitar banner informativo {$a->no}';
$string['infobannerenabledsetting_desc'] = 'Com esta configuração, você pode habilitar o banner informativo {$a->no}.';
$string['infobannercontentsetting'] = 'Conteúdo do banner informativo {$a->no}';
$string['infobannercontentsetting_desc'] = 'Aqui você insere a informação que deve ser exibida no banner informativo {$a->no}.';
$string['infobannerpagessetting'] = 'Layouts de página para exibir o banner informativo {$a->no}';
$string['infobannerpagessetting_desc'] = 'Com esta configuração, você pode selecionar os layouts de página nos quais o banner informativo {$a->no} deve ser exibido.';
$string['infobannerbsclasssetting'] = 'Classe Bootstrap do banner informativo {$a->no}';
$string['infobannerbsclasssetting_desc'] = 'Com esta configuração, você pode selecionar o estilo Bootstrap com o qual o banner informativo {$a->no} deve ser exibido. Se você escolher a opção \'Sem cor Bootstrap\', o banner será exibido sem nenhuma cor específica do Bootstrap, dando a você a liberdade de estilizar o banner no editor de rich text.';
$string['infobannerordersetting'] = 'Posição de ordenação do banner informativo {$a->no}';
$string['infobannerordersetting_desc'] = 'Com esta configuração, você define a posição de ordenação do banner informativo {$a->no}. Por padrão, os banners são ordenados de cima para baixo conforme aparecem nesta página de configurações. No entanto, você pode definir outra posição de ordenação. Se atribuir a mesma posição a dois ou mais banners, eles serão ordenados conforme a ordem nesta página. Se você posicionar banners informativos acima e abaixo do cabeçalho da página, eles serão ordenados separadamente nessas duas áreas conforme a posição definida.';
$string['infobannermodesetting'] = 'Modo de exibição do banner informativo {$a->no}';
$string['infobannermodesetting_desc'] = 'Com esta configuração, você pode definir se o banner informativo {$a->no} deve ser um banner permanente (sempre exibido) ou controlado por tempo (exibido apenas dentro do intervalo configurado).';
$string['infobannerdismissiblesetting'] = 'Banner informativo {$a->no} dispensável';
$string['infobannerdismissiblesetting_desc'] = 'Com esta configuração, você pode tornar o banner informativo {$a->no} dispensável. Se o usuário clicar no botão de fechar (x) no banner, ele será ocultado permanentemente para este usuário. A visibilidade não é redefinida automaticamente mesmo se você alterar o conteúdo do banner. Para reexibir o banner para todos os usuários, clique no botão \'Redefinir visibilidade\' abaixo.';
$string['infobannerstartsetting'] = 'Data/hora de início do banner informativo {$a->no}';
$string['infobannerstartsetting_desc'] = 'Com esta configuração, você define a partir de quando o banner informativo {$a->no} deve ser exibido. O horário configurado é interpretado como o horário do servidor, não o horário do usuário.';
$string['infobannerendsetting'] = 'Data/hora de término do banner informativo {$a->no}';
$string['infobannerendsetting_desc'] = 'Com esta configuração, você define até quando o banner informativo {$a->no} deve ser exibido. O horário configurado é interpretado como o horário do servidor, não o horário do usuário.';
$string['infobannerendsetting_beforestart'] = 'A data/hora de término do banner informativo {$a->no} não pode ser anterior à sua data/hora de início. A data/hora de término não foi salva.';
$string['infobannerpositionsetting'] = 'Posição do banner informativo {$a->no} em relação ao cabeçalho';
$string['infobannerpositionsetting_desc'] = 'Com esta configuração, você define onde o banner informativo {$a->no} deve ser exibido em relação ao cabeçalho/título da página. Por padrão, o banner é exibido acima do cabeçalho. No entanto, você pode optar por exibi-lo abaixo do cabeçalho. Na página de login, esta configuração não tem efeito pois não há cabeçalho de página.';
$string['infobannerpositionabove'] = 'Acima do cabeçalho da página';
$string['infobannerpositionbelow'] = 'Abaixo do cabeçalho da página';
// Settings: Advertisement tiles tab.
$string['tilestab'] = 'Mosaicos promocionais (Tiles)';
// ... Section: Advertisement tiles general.
$string['tilesgeneralheading'] = 'Mosaicos promocionais gerais';
$string['tilecolumnssetting'] = 'Número de colunas de mosaicos por linha';
$string['tilecolumnssetting_desc'] = 'Aqui você define o número de colunas por linha na grade apresentada de mosaicos promocionais. Observe que este número de colunas se aplica a telas de desktop/maiores. Em telas menores e dispositivos móveis, as colunas são ajustadas automaticamente.';
$string['tilefrontpagepositionsetting'] = 'Posição dos mosaicos na página inicial do site';
$string['tilefrontpagepositionsetting_desc'] = 'Os mosaicos promocionais são exibidos apenas na página inicial do site. Com esta configuração, você controla se os mosaicos são exibidos antes ou depois do conteúdo da página inicial. Se quiser mostrar apenas os mosaicos na página inicial e nada mais, todo o restante do conteúdo pode ser removido alterando as <a href="{$a->url}">configurações da página inicial</a>.';
$string['tilefrontpagepositionsetting_before'] = 'Antes do conteúdo da página inicial do site';
$string['tilefrontpagepositionsetting_after'] = 'Depois do conteúdo da página inicial do site';
$string['tileheightsetting'] = 'Altura dos mosaicos promocionais';
$string['tileheightsetting_desc'] = 'Com esta configuração, você controla a altura dos mosaicos promocionais. A altura configurada é a altura mínima de cada mosaico. Se o conteúdo de um mosaico for mais alto que a altura configurada, toda a linha de mosaicos será automaticamente ampliada conforme necessário.';
// ... Section: Advertisement tiles.
$string['tileheading'] = 'Mosaico promocional {$a->no}';
$string['tilebackgroundimagepositionsetting'] = 'Posição da imagem de fundo do mosaico {$a->no}';
$string['tilebackgroundimagepositionsetting_desc'] = 'Com esta configuração, você controla o posicionamento da imagem de fundo dentro do container do mosaico promocional {$a->no}. O primeiro valor é a posição horizontal e o segundo valor é a posição vertical.';
$string['tilebackgroundimagesizesetting'] = 'Tamanho da imagem de fundo do mosaico promocional {$a->no}';
$string['tilebackgroundimagesizesetting_desc'] = 'Com esta configuração, você controla como a imagem de fundo do mosaico promocional {$a->no} é redimensionada dentro do mosaico. Use \'Cover\' para preencher totalmente o mosaico (o que pode cortar partes da imagem), \'Contain\' para mostrar a imagem inteira (sem cortes, mas podendo deixar espaços vazios), \'Auto\' para usar o tamanho intrínseco da imagem ou um valor percentual para redimensionar proporcionalmente ao container.';
$string['tilebackgroundimagesizesetting_auto'] = 'Automático';
$string['tilebackgroundimagesizesetting_contain'] = 'Conter (Contain)';
$string['tilebackgroundimagesizesetting_cover'] = 'Cobrir (Cover)';
$string['tilebackgroundimagesizesetting_90percent'] = '90%';
$string['tilebackgroundimagesizesetting_75percent'] = '75%';
$string['tilebackgroundimagesizesetting_50percent'] = '50%';
$string['tilebackgroundimagesizesetting_25percent'] = '25%';
$string['tilebackgroundimagesetting'] = 'Imagem de fundo do mosaico promocional {$a->no}';
$string['tilebackgroundimagesetting_desc'] = 'Aqui você pode enviar um arquivo de imagem que será exibido como imagem de fundo atrás do conteúdo do mosaico promocional {$a->no}. Certifique-se de que o conteúdo continue legível sobre a imagem. Esta é uma configuração opcional; o mosaico funcionará mesmo se nenhuma imagem de fundo for enviada.';
$string['tilecontentsetting'] = 'Conteúdo do mosaico promocional {$a->no}';
$string['tilecontentsetting_desc'] = 'Aqui você insere o conteúdo que deve ser exibido no mosaico promocional {$a->no}. O conteúdo é exibido no centro do mosaico. Esta é uma configuração opcional; o mosaico será exibido mesmo sem conteúdo.';
$string['tilecontentstylesetting'] = 'Estilo do conteúdo do mosaico promocional {$a->no}';
$string['tilecontentstylesetting_dark'] = 'Escuro (fonte preta para imagens de fundo claras)';
$string['tilecontentstylesetting_darkshadow'] = 'Escuro com sombra (fonte preta com sombra clara para imagens de fundo claras)';
$string['tilecontentstylesetting_desc'] = 'Aqui você pode modificar o estilo do conteúdo do mosaico promocional {$a->no}. Por padrão, o estilo do conteúdo é controlado pelo que você define no editor de rich text acima. No entanto, para permitir uma estilização consistente, especialmente ao usar texto sobre imagens, você pode sobrepor o estilo aqui.';
$string['tilecontentstylesetting_nochange'] = 'Sem alteração (controlar toda a estilização no editor de rich text)';
$string['tilecontentstylesetting_light'] = 'Claro (fonte branca para imagens de fundo escuras)';
$string['tilecontentstylesetting_lightshadow'] = 'Claro com sombra (fonte branca com sombra escura para imagens de fundo escuras)';
$string['tileenabledsetting'] = 'Habilitar mosaico promocional {$a->no}';
$string['tileenabledsetting_desc'] = 'Com esta configuração, você pode habilitar o mosaico promocional {$a->no}.';
$string['tilelinksetting'] = 'URL do link do mosaico promocional {$a->no}';
$string['tilelinksetting_desc'] = 'Aqui você pode definir uma URL (interna do Moodle ou externa) que será oferecida como um botão de link no final do mosaico promocional {$a->no}. Esta é uma configuração opcional; o mosaico funcionará mesmo se nenhuma URL de link for definida.';
$string['tilelinktitlefallback'] = 'Link';
$string['tilelinktitlesetting'] = 'Título do link do mosaico promocional {$a->no}';
$string['tilelinktitlesetting_desc'] = 'Aqui você pode definir um título que será usado como rótulo do botão de link assim que uma URL for definida no mosaico {$a->no}. Observe que, se você definir uma URL mas não definir um título, o botão será rotulado simplesmente como \'Link\'.';
$string['tilelinktargetsetting'] = 'Destino do link do mosaico promocional {$a->no}';
$string['tilelinktargetsetting_desc'] = 'Aqui você pode definir o destino do link configurado para o botão no mosaico promocional {$a->no}.';
$string['tilelinktargetsetting_samewindow'] = 'Mesma janela';
$string['tilelinktargetsetting_newtab'] = 'Nova aba';
$string['tileordersetting'] = 'Posição de ordenação do mosaico promocional {$a->no}';
$string['tileordersetting_desc'] = 'Com esta configuração, você define a posição de ordenação do mosaico promocional {$a->no}. Por padrão, os mosaicos são ordenados de cima para baixo e da esquerda para a direita conforme aparecem nesta página de configurações. No entanto, você pode definir outra posição com esta configuração. Se atribuir a mesma posição a dois ou mais mosaicos, eles serão ordenados conforme a ordem nesta página.';
$string['tiletitlesetting'] = 'Título do mosaico promocional {$a->no}';
$string['tiletitlesetting_desc'] = 'Aqui você insere o título a ser exibido no mosaico promocional {$a->no}. Esta é uma configuração opcional; o mosaico será exibido mesmo se você não definir um título.';
// Settings: Slider tab.
$string['slidertab'] = 'Slider (Carrossel)';
// ... Section: Slider general.
$string['slidergeneralheading'] = 'Slider geral';
$string['slideranimationsetting'] = 'Tipo de animação do slider';
$string['slideranimationsetting_desc'] = 'Com esta configuração, você controla a animação do slider. \'Slide\' aplica uma animação de deslizamento e \'Fade\' aplica uma animação de esmaecimento.';
$string['slideranimationsetting_fade'] = 'Esmaecimento (Fade)';
$string['slideranimationsetting_slide'] = 'Deslizamento (Slide)';
$string['slidervariantsetting'] = 'Variante do slider';
$string['slidervariantsetting_desc'] = 'Com esta configuração, você controla a variante do slider. A variante clara usa cores claras para os controles, indicadores e legendas (para fundos escuros), enquanto a variante escura usa cores escuras para esses elementos (para fundos claros).';
$string['slidervariantsetting_dark'] = 'Variante escura (para fundos claros)';
$string['slidervariantsetting_light'] = 'Variante clara (para fundos escuros)';
$string['sliderarrownavsetting'] = 'Habilitar navegação por setas';
$string['sliderarrownavsetting_desc'] = 'Com esta configuração, você pode adicionar setas de navegação em ambos os lados do slider.';
$string['sliderfrontpagepositionsetting'] = 'Posição do slider na página inicial do site';
$string['sliderfrontpagepositionsetting_desc'] = 'O slider é exibido apenas na página inicial do site. Com esta configuração, você controla se o slider é exibido antes ou depois do conteúdo da página inicial. Se quiser mostrar apenas o slider na página inicial e nada mais, todo o restante do conteúdo pode ser removido alterando as <a href="{$a->url}">configurações da página inicial</a>.';
$string['sliderfrontpagepositionsetting_afterafter'] = 'Depois do conteúdo da página inicial (e depois dos mosaicos promocionais)';
$string['sliderfrontpagepositionsetting_afterbefore'] = 'Depois do conteúdo da página inicial (mas antes dos mosaicos promocionais)';
$string['sliderfrontpagepositionsetting_beforeafter'] = 'Antes do conteúdo da página inicial (mas depois dos mosaicos promocionais)';
$string['sliderfrontpagepositionsetting_beforebefore'] = 'Antes do conteúdo da página inicial (e antes dos mosaicos promocionais)';
$string['sliderindicatornavsetting'] = 'Habilitar indicadores de navegação do slider';
$string['sliderindicatornavsetting_desc'] = 'Com esta configuração, você pode adicionar indicadores de navegação (pontos) na parte inferior do slider.';
$string['sliderintervalsetting'] = 'Intervalo de transição do slider';
$string['sliderintervalsetting_desc'] = 'Com esta configuração, você controla quanto tempo cada slide é exibido em milissegundos. O valor mínimo é 1000 (1 segundo) e o máximo é 10000 (10 segundos).';
$string['sliderkeyboardsetting'] = 'Permitir controle do slider por teclado';
$string['sliderkeyboardsetting_desc'] = 'Com esta configuração, você habilita o uso das teclas direcionais do teclado para controlar o slider. Observe que desativar isso reduz a acessibilidade.';
$string['sliderpausesetting'] = 'Pausar slider ao passar o mouse';
$string['sliderpausesetting_desc'] = 'Com esta configuração, você impede que o slider avance automaticamente quando o usuário passa o mouse sobre um slide. Observe que desativar isso reduz a acessibilidade.';
$string['sliderridesetting'] = 'Avanço automático dos slides';
$string['sliderridesetting_desc'] = 'Com esta configuração, você controla o comportamento de avanço automático do slider. \'No carregamento da página\' inicia o ciclo assim que a página termina de carregar; \'Após interação\' começará o ciclo depois que o usuário interagir com o slider; \'Nunca\' desativa o ciclo automático por completo, exigindo cliques do usuário.';
$string['sliderridesetting_afterinteraction'] = 'Após interação';
$string['sliderridesetting_never'] = 'Nunca';
$string['sliderridesetting_onpageload'] = 'No carregamento da página';
$string['sliderwrapsetting'] = 'Ciclar continuamente pelos slides (Loop contínuo)';
$string['sliderwrapsetting_desc'] = 'Com esta configuração, o slider cicla continuamente por todos os slides em loop. Se desativado, o slider parará no último slide.';
// ... Section: Slides.
$string['slideheading'] = 'Slide {$a->no}';
$string['slidebackgroundimagealtsetting'] = 'Atributo alt da imagem de fundo do slide {$a->no}';
$string['slidebackgroundimagealtsetting_desc'] = 'Aqui você pode definir um atributo alt (texto alternativo) para a imagem do slide {$a->no}. Esta é uma configuração opcional; o slide será exibido mesmo sem o atributo alt. Observe que não fornecer um atributo alt reduz a acessibilidade.';
$string['slidebackgroundimagesetting'] = 'Imagem de fundo do slide {$a->no}';
$string['slidebackgroundimagesetting_desc'] = 'Aqui você pode enviar um arquivo de imagem que será exibido como imagem de fundo atrás do conteúdo do slide {$a->no}. Certifique-se de que o conteúdo continue legível sobre a imagem. Tente também garantir que a proporção de aspecto de todas as imagens seja igual para evitar oscilações na troca de slides. Esta é uma configuração obrigatória; o slide não será exibido se nenhuma imagem for enviada.';
$string['slidecaptionsetting'] = 'Legenda do slide {$a->no}';
$string['slidecaptionsetting_desc'] = 'Aqui você insere a legenda a ser exibida no slide {$a->no}. A legenda é exibida na parte inferior central do slide. Esta é uma configuração opcional.';
$string['slidecontentsetting'] = 'Conteúdo do slide {$a->no}';
$string['slidecontentsetting_desc'] = 'Aqui você insere o conteúdo a ser exibido no slide {$a->no}. O conteúdo é exibido na parte inferior central do slide, abaixo da legenda se houver. O editor produz texto alinhado à esquerda por padrão, mas você pode centralizar para uma estética melhor. Evite adicionar conteúdo em excesso, pois o texto excedente será simplesmente cortado em dispositivos pequenos.';
$string['slidecontentstylesetting'] = 'Estilo do conteúdo do slide {$a->no}';
$string['slidecontentstylesetting_dark'] = 'Escuro (fonte preta para imagens de fundo claras)';
$string['slidecontentstylesetting_darkshadow'] = 'Escuro com sombra (fonte preta com sombra clara para imagens de fundo claras)';
$string['slidecontentstylesetting_desc'] = 'Aqui você pode modificar o estilo do conteúdo do slide {$a->no}. Por padrão, o estilo é controlado pela variante configurada do slider e pode ser sobreposto no editor de rich text. No entanto, para manter a consistência em imagens de fundo específicas, você pode sobrepor o estilo do conteúdo aqui também.';
$string['slidecontentstylesetting_light'] = 'Claro (fonte branca para imagens de fundo escuras)';
$string['slidecontentstylesetting_lightshadow'] = 'Claro com sombra (fonte branca com sombra escura para imagens de fundo escuras)';
$string['slidecontentstylesetting_nochange'] = 'Controlado pela variante do slider';
$string['slideenabledsetting'] = 'Habilitar slide {$a->no}';
$string['slideenabledsetting_desc'] = 'Com esta configuração, você pode habilitar o slide {$a->no}.';
$string['slidelinksetting'] = 'URL do link do slide {$a->no}';
$string['slidelinksetting_desc'] = 'Aqui você pode definir uma URL (interna do Moodle ou externa) para a qual o slide {$a->no} direcionará. Esta é uma configuração opcional.';
$string['slidelinktitlesetting'] = 'Título do link do slide {$a->no}';
$string['slidelinktitlesetting_desc'] = 'Aqui você pode definir um título de link que é apresentado como tooltip assim que o usuário passa o mouse sobre o slide {$a->no}. Esta é uma configuração opcional. Observe que não fornecer um título de link reduz a acessibilidade.';
$string['slidelinksourcesetting'] = 'Origem do link do slide {$a->no}';
$string['slidelinksourcesetting_desc'] = 'Aqui você controla quais elementos do slider direcionam para a URL do link informada. Você pode escolher entre vincular apenas a imagem de fundo, apenas os elementos de texto (legenda e conteúdo) ou ambos.';
$string['slidelinksourcesetting_both'] = 'Imagem de fundo e elementos de texto';
$string['slidelinksourcesetting_image'] = 'Apenas imagem de fundo';
$string['slidelinksourcesetting_text'] = 'Apenas elementos de texto';
$string['slidelinktargetsetting'] = 'Destino do link do slide {$a->no}';
$string['slidelinktargetsetting_desc'] = 'Aqui você define o destino do link configurado para o slide {$a->no}.';
$string['slidelinktargetsetting_samewindow'] = 'Mesma janela';
$string['slidelinktargetsetting_newtab'] = 'Nova aba';
$string['slideordersetting'] = 'Posição de ordenação do slide {$a->no}';
$string['slideordersetting_desc'] = 'Com esta configuração, você define a posição de ordenação do slide {$a->no}. Por padrão, os slides são ordenados conforme aparecem nesta página de configurações. No entanto, você pode definir outra posição com esta configuração. Se atribuir a mesma posição a dois ou mais slides, eles serão ordenados conforme a ordem nesta página.';
$string['slideintervalsetting'] = 'Intervalo individual do slide {$a->no}';
$string['slideintervalsetting_desc'] = 'Com esta configuração, você pode definir um intervalo individual para o slide {$a->no} em milissegundos. Isso sobreporá a configuração global de intervalo do slider para este slide específico. Se deixar em branco, o slide usará o intervalo global.';

// Settings: Functionality page.
$string['configtitlefunctionality'] = 'Funcionalidades';

// Settings: Courses tab.
$string['coursestab'] = 'Cursos';
// ... Section: Course related hints for teachers.
$string['courserelatedhintsforteachersheading'] = 'Avisos de curso para professores';
// ... ... Setting: Show hint for switched role setting.
$string['showswitchedroleincoursesetting'] = 'Exibir aviso de papel alternado';
$string['showswitchedroleincoursesetting_desc'] = 'Com esta configuração, um aviso aparecerá no cabeçalho do curso se o usuário tiver alternado seu papel no curso. Por padrão, essa informação só é exibida próximo ao avatar do usuário no menu do usuário. Ao ativar esta opção, você exibe essa informação — juntamente com um link para retornar ao papel normal — também dentro da página do curso.';
$string['switchedroleto'] = 'Você está visualizando este curso atualmente com o papel: <strong>{$a->role}</strong>';
// ... ... Setting: Show hint for hidden course.
$string['showhintcoursehiddensetting'] = 'Exibir aviso em cursos ocultos';
$string['showhintcoursehiddensetting_desc'] = 'Com esta configuração, um aviso aparecerá no cabeçalho do curso enquanto a visibilidade do curso estiver definida como oculta. Isso ajuda a identificar o estado de visibilidade de um curso rapidamente sem precisar verificar as configurações do curso.';
$string['showhintcoursehiddengeneral'] = 'Este curso está atualmente <strong>oculto</strong>. Apenas professores inscritos podem acessar este curso quando oculto.';
$string['showhintcoursehiddensettingslink'] = 'Você pode alterar a visibilidade nas <a href="{$a->url}">configurações do curso</a>.';
// ... ... Setting: Show hint for forum notifications in hidden courses.
$string['showhintforumnotificationssetting'] = 'Exibir aviso para notificações de fórum em cursos ocultos';
$string['showhintforumnotificationssetting_desc'] = 'Com esta configuração, um aviso aparecerá não apenas no cabeçalho do curso, mas também nos fóruns enquanto o curso estiver oculto. Isso serve para esclarecer que as notificações de mensagens nos fóruns não são enviadas aos estudantes e ajudar os professores a entenderem essa condição.';
$string['showhintforumnotifications'] = 'Este curso está atualmente <strong>oculto</strong>. Isso significa que os <strong>estudantes não serão notificados</strong> online ou por e-mail sobre mensagens publicadas neste fórum.';
// ... ... Setting: Show hint for unrestricted self enrolment.
$string['showhintcourseselfenrolsetting'] = 'Exibir aviso para autoinscrição sem chave de inscrição';
$string['showhintcourseselfenrolsetting_desc'] = 'Com esta configuração, um aviso aparecerá no cabeçalho do curso se o curso estiver visível e a autoinscrição sem chave de inscrição estiver aberta.';
$string['showhintcourseselfenrolstartcurrently'] = 'Este curso está visível para todos e a <strong>autoinscrição sem chave de inscrição</strong> está aberta.';
$string['showhintcourseselfenrolstartfuture'] = 'Este curso está visível para todos e a <strong>autoinscrição sem chave de inscrição</strong> está programada para abrir no futuro.';
$string['showhintcourseselfenrolunlimited'] = 'O método de inscrição <strong>{$a->name}</strong> permite autoinscrição irrestrita por tempo indeterminado.';
$string['showhintcourseselfenroluntil'] = 'O método de inscrição <strong>{$a->name}</strong> permite autoinscrição irrestrita até {$a->until}.';
$string['showhintcourseselfenrolfrom'] = 'O método de inscrição <strong>{$a->name}</strong> permite autoinscrição irrestrita a partir de {$a->from}.';
$string['showhintcourseselfenrolsince'] = 'O método de inscrição <strong>{$a->name}</strong> permite autoinscrição irrestrita atualmente.';
$string['showhintcourseselfenrolfromuntil'] = 'O método de inscrição <strong>{$a->name}</strong> permite autoinscrição irrestrita de {$a->from} até {$a->until}.';
$string['showhintcourseselfenrolsinceuntil'] = 'O método de inscrição <strong>{$a->name}</strong> permite autoinscrição irrestrita até {$a->until}.';
$string['showhintcourseselfenrolinstancecallforaction'] = 'Se você não deseja que qualquer usuário do Moodle tenha acesso livre a este curso, restrinja as configurações de autoinscrição.';
// ... ... Setting: Show hint for guest enrolment.
$string['showhintcourseguestenrolsetting'] = 'Exibir aviso para acesso de visitantes';
$string['showhintcourseguestenrolsetting_desc'] = 'Com esta configuração, um aviso aparecerá no cabeçalho do curso se o curso estiver visível e o acesso como visitante estiver permitido.';
$string['showhintcourseguestenrolsetting_note'] = 'Nota: Se você quiser enriquecer o aviso com um link para o curso, você tem o marcador {&dollar;a->courseid} disponível na personalização de idioma.';
$string['showhintcourseguestenrolsetting_withoutpassword'] = 'Sim, mas apenas se nenhuma senha de visitante estiver definida';
$string['showhintcourseguestenrolsetting_always'] = 'Sim, mesmo se uma senha de visitante estiver definida';
$string['showhintcourseguestenrolhint'] = 'Este curso está visível para todos e o <strong>acesso como visitante sem senha</strong> está liberado.';
$string['showhintcourseguestenrolhintalways'] = 'Este curso está visível para todos e o acesso como visitante com senha está disponível.';
$string['showhintcourseguestenrolauthonly'] = 'Todos os usuários autenticados do Moodle podem acessar o conteúdo deste curso livremente sem precisar se inscrever.';
$string['showhintcourseguestenrolauthonlyalways'] = 'Todos os usuários autenticados do Moodle podem acessar o conteúdo deste curso sem se inscrever se souberem a senha de visitante.';
$string['showhintcourseguestenroleveryone'] = 'Todos os usuários do Moodle e até pessoas sem conta no Moodle podem acessar o conteúdo deste curso livremente sem inscrição.';
$string['showhintcourseguestenroleveryonealways'] = 'Todos os usuários do Moodle e até pessoas sem conta no Moodle podem acessar o conteúdo deste curso sem inscrição se souberem a senha de visitante.';
$string['showhintcourseguestenrolcallforaction'] = 'Se você não deseja conceder acesso livre a este curso, desative o acesso como visitante ou defina uma senha nas <a href="{$a->url}">configurações do curso</a>.';
$string['showhintcourseguestenrolcallforactionalways'] = 'Se você não deseja conceder acesso de visitante a este curso, desative o acesso como visitante nas <a href="{$a->url}">configurações do curso</a>.';
// ... Section: Course related hints for students.
$string['courserelatedhintsforstudentsheading'] = 'Avisos de curso para estudantes';
// ... ... Setting: Show hint for guest access.
$string['showhintcoursguestaccesssetting'] = 'Exibir aviso para acesso como visitante';
$string['showhintcourseguestaccesssetting_desc'] = 'Com esta configuração, um aviso aparecerá no cabeçalho do curso quando um usuário o estiver acessando como visitante. Se o curso oferecer autoinscrição ativa, um link para a página de inscrição também será apresentado ao usuário.';
$string['showhintcourseguestaccessgeneral'] = 'Você está visualizando este curso como <strong>{$a->role}</strong>.';
$string['showhintcourseguestaccesslink'] = 'Para ter acesso completo ao curso, você pode <a href="{$a->url}">se inscrever neste curso</a>.';

// Settings: Accessibility page.
$string['configtitleaccessibility'] = 'Acessibilidade';

// Settings: Administration tab.
$string['administrationtab'] = 'Administração';
// ... Section: Course management.
$string['coursemanagementheading'] = 'Gerenciamento de cursos';
// ... ... Setting: Show view course icon in course management.
$string['showviewcourseiconincoursemgntsetting'] = 'Exibir ícone de visualização de curso';
$string['showviewcourseiconincoursemgntsesetting_desc'] = 'Por padrão, na <a href="{$a}">página de gerenciamento de cursos</a>, o Moodle exige que você abra os detalhes do curso ou passe pelas configurações antes de clicar em um elemento adicional para visualizar o curso. Ao ativar esta configuração, você adiciona um ícone \'Visualizar curso\' diretamente na listagem da categoria na página de gerenciamento de cursos.';

// Settings: Declaration tab.
$string['accessibilitydeclarationtab'] = 'Declaração';
// ... Section: Declaration of accessibility page.
$string['accessibilitydeclarationheading'] = 'Declaração de acessibilidade';
// ... ... Setting: Enable declaration of accessibility page.
$string['enableaccessibilitydeclarationsetting'] = 'Habilitar página de declaração de acessibilidade';
$string['enableaccessibilitydeclarationsetting_desc'] = 'Com esta configuração, você pode habilitar uma página de declaração de acessibilidade. Ela se comportará exatamente como as <a href="{$a->url}">outras páginas estáticas</a> no Boost Union.';
$string['accessibilitydeclarationdisabled'] = 'A página de informações de declaração de acessibilidade está desativada para este site. Não há nada para ver aqui.';
// ... ... Setting: Declaration of accessibility page content.
$string['accessibilitydeclarationcontentsetting'] = 'Conteúdo da página de declaração de acessibilidade';
$string['accessibilitydeclarationcontentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido em uma página de declaração de acessibilidade.';
// ... ... Setting: Declaration of accessibility page title.
$string['accessibilitydeclarationpagetitledefault'] = 'Declaração de acessibilidade';
$string['accessibilitydeclarationpagetitlesetting'] = 'Título da página de declaração de acessibilidade';
$string['accessibilitydeclarationpagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página de declaração de acessibilidade. Este texto também será usado como texto do link para a página de declaração de acessibilidade se você configurar \'Posição do link da declaração de acessibilidade\' adequadamente.';
// ... ... Setting: Declaration of accessibility page link position.
$string['accessibilitydeclarationlinkpositionnone'] = 'Não exibir automaticamente um link para a página de declaração de acessibilidade';
$string['accessibilitydeclarationlinkpositionfootnote'] = 'Adicionar um link para a página de declaração de acessibilidade na nota de rodapé';
$string['accessibilitydeclarationlinkpositionfooter'] = 'Adicionar um link para a página de declaração de acessibilidade no ícone de rodapé (ponto de interrogação)';
$string['accessibilitydeclarationlinkpositionboth'] = 'Adicionar um link para a página de declaração de acessibilidade na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['accessibilitydeclarationlinkpositionsetting'] = 'Posição do link da declaração de acessibilidade';
$string['accessibilitydeclarationlinkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página de declaração de acessibilidade deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// Settings: Support page tab.
$string['accessibilitysupporttab'] = 'Página de suporte';
// ... Section: Accessibility support page.
$string['accessibilitysupportheading'] = 'Página de suporte de acessibilidade';
$string['accessibilitysupportsubmit'] = 'Enviar';
// ... ... Setting: Enable accessibility support page.
$string['enableaccessibilitysupportsetting'] = 'Habilitar página de suporte de acessibilidade';
$string['enableaccessibilitysupportsetting_desc'] = 'Com esta configuração, você pode habilitar uma página de suporte de acessibilidade. Ela se comportará de forma semelhante à <a href="{$a->url}">página de suporte do site do Moodle</a>.';
$string['accessibilitysupportdisabled'] = 'A página de suporte de acessibilidade está desativada para este site. Não há nada para ver aqui.';
$string['accessibilitysupportdefaultsubject'] = 'Feedback de acessibilidade';
$string['accessibilitysupportusermailsubject'] = 'Solicitação de suporte de acessibilidade';
$string['accessibilitysupportmessagesent'] = 'Sua solicitação de suporte de acessibilidade foi enviada.';
$string['accessibilitysupportmessagenotsent'] = 'Infelizmente, sua solicitação de suporte de acessibilidade não pôde ser enviada.';
$string['accessibilitysupportmessagetryagain'] = 'Por favor, tente novamente mais tarde.';
$string['accessibilitysupportmessagetryalternative'] = 'Por favor, tente novamente mais tarde ou envie um e-mail diretamente para <a href="mailto:{$a}">{$a}</a>.';
// ... ... Setting: Accessibility support page content.
$string['accessibilitysupportcontentsetting'] = 'Conteúdo da página de suporte de acessibilidade';
$string['accessibilitysupportcontentsetting_desc'] = 'Nesta configuração, você pode adicionar conteúdo em rich text que será exibido na página de suporte de acessibilidade, juntamente com um formulário para enviar feedback sobre acessibilidade ou relatar uma barreira.';
$string['accessibilitysupportcontentdefault'] = '<p>Se você tiver algum feedback sobre acessibilidade ou quiser relatar uma barreira, use o formulário abaixo.</p><p>Você trabalha com tecnologia assistiva como leitores de tela, ampliadores, controle por voz ou software de reconhecimento de fala? Se sim, especifique quais. Para nos ajudar a processar sua solicitação, você pode permitir que o formulário envie automaticamente as seguintes informações junto com sua mensagem: A URL onde você estava quando abriu este formulário de suporte e algumas informações sobre o seu navegador.</p>';
// ... ... Setting: Accessibility support page title.
$string['accessibilitysupportpagetitledefault'] = 'Suporte de acessibilidade';
$string['accessibilitysupportpagetitlesetting'] = 'Título da página de suporte de acessibilidade';
$string['accessibilitysupportpagetitlesetting_desc'] = 'Nesta configuração, você pode definir o título da página de suporte de acessibilidade. Este texto também será usado como texto de link se você configurar \'Posição do link da página de suporte de acessibilidade\' adequadamente.';
// ... ... Setting: Accessibility support page link position.
$string['accessibilitysupportlinkpositionnone'] = 'Não exibir automaticamente um link para a página de suporte de acessibilidade';
$string['accessibilitysupportlinkpositionfootnote'] = 'Adicionar um link para a página de suporte de acessibilidade na nota de rodapé';
$string['accessibilitysupportlinkpositionfooter'] = 'Adicionar um link para a página de suporte de acessibilidade no ícone de rodapé (ponto de interrogação)';
$string['accessibilitysupportlinkpositionboth'] = 'Adicionar um link para a página de suporte de acessibilidade na nota de rodapé e no ícone de rodapé (ponto de interrogação)';
$string['accessibilitysupportlinkpositionsetting'] = 'Posição do link da página de suporte de acessibilidade';
$string['accessibilitysupportlinkpositionsetting_desc'] = 'Nesta configuração, você pode definir se um link para a página de suporte de acessibilidade deve ser adicionado automaticamente à página do Moodle. Se você não quiser exibir um link automaticamente, poderá adicionar um link para {$a->url} manualmente em qualquer lugar no Moodle.';
// ... ... Setting: Allow accessibility support page without login.
$string['allowaccessibilitysupportwithoutlogin'] = 'Permitir acesso à página de suporte de acessibilidade sem login';
$string['allowaccessibilitysupportwithoutlogin_desc'] = 'Se esta configuração estiver ativada, a página de suporte de acessibilidade será exibida para usuários que não estão conectados. Se estiver desativada, apenas usuários conectados poderão acessá-la.';
// ... ... Setting: Enable accessibility button.
$string['enableaccessibilitysupportfooterbuttonsetting'] = 'Habilitar botão de rodapé do suporte de acessibilidade';
$string['enableaccessibilitysupportfooterbuttonsetting_desc'] = 'Com esta configuração, você pode adicionar um link para a página de suporte de acessibilidade como um ícone flutuante de acessibilidade acima do ícone de rodapé (ponto de interrogação).';
// ... ... Setting: Allow anonymous support page submissions
$string['allowanonymoussubmitssetting'] = 'Permitir envios anônimos na página de suporte';
$string['allowanonymoussubmitssetting_desc'] = 'Com esta configuração, você pode permitir que o usuário envie o feedback de acessibilidade anonimamente através da página de suporte. Os usuários poderão decidir se desejam enviar o feedback anonimamente (sem enviar nome de usuário e e-mail) ou não.';
$string['accessibilitysupportanonymouscheckbox'] = 'Prefiro enviar minha solicitação de suporte de acessibilidade anonimamente';
$string['accessibilitysupportanonymoususer'] = 'Usuário anônimo';
$string['accessibilitysupportanonymousemail'] = 'anonymous@email.invalid';
$string['accessibilitysupportsentforanonymoususer'] = 'O usuário solicitou enviar este feedback de acessibilidade anonimamente.';
// ... ... Setting: Allow sending technical information along.
$string['allowsendtechinfoalongsetting'] = 'Permitir envio de informações técnicas';
$string['allowsendtechinfoalongsetting_desc'] = 'Com esta configuração, você pode permitir que o usuário envie informações técnicas na página de suporte de acessibilidade. Os usuários poderão decidir se desejam enviar informações técnicas ou não.';
$string['accessibilitysupporttechinfocheckbox'] = 'Concordo em enviar as seguintes informações técnicas junto com minha mensagem';
$string['accessibilitysupporttechinfo'] = 'Informações técnicas';
$string['accessibilitysupporttechinfolabel'] = 'Informações técnicas a serem enviadas';
$string['accessibilitysupporttechinforeferrer'] = 'Página de referência (URL anterior)';
$string['accessibilitysupporttechinfosysinfo'] = 'Informações do sistema';
// ... ... Setting: Accessibility support user mail.
$string['accessibilitysupportusermail'] = 'E-mail de destino do suporte de acessibilidade';
$string['accessibilitysupportusermail_desc'] = 'Aqui você define o endereço de e-mail para o qual as solicitações de suporte de acessibilidade devem ser enviadas. Se deixar este campo vazio, as solicitações serão enviadas para o <a href="{$a->url}">contato de suporte do site configurado</a>.';
$string['accessibilitysupportuserfirstname'] = 'Acessibilidade';
$string['accessibilitysupportuserlastname'] = 'Suporte';
// ... ... Setting: Accessibility support page screenreader title
$string['accessibilitysupportpagesrlinktitledefault'] = 'Obter suporte de acessibilidade';
$string['accessibilitysupportpagesrlinktitlesetting'] = 'Título do link para leitor de tela na página de suporte';
$string['accessibilitysupportpagesrlinktitlesetting_desc'] = 'Nesta configuração, você pode definir o título do link para leitores de tela na página de suporte de acessibilidade. Este texto será usado como texto de link exibido apenas para leitores de tela.';
// ... ... Setting: Add re-captcha to accessibility support page
$string['accessibilitysupportrecaptcha'] = 'Adicionar reCAPTCHA à página de suporte de acessibilidade';
$string['accessibilitysupportrecaptcha_desc'] = 'Com esta configuração, você controla se um reCAPTCHA é adicionado à página de suporte de acessibilidade para evitar spam e abusos, assim como no <a href="{$a->support}">formulário de suporte do núcleo do Moodle</a>. No entanto, adicionar reCAPTCHA introduz uma barreira de acessibilidade adicional para usuários de leitores de tela, o que pode ser contraproducente. Escolha com cautela. Observe também que, mesmo ativado, o reCAPTCHA só será exibido se você definir as <a href="{$a->settings}">chaves de API nas configurações de autenticação</a>.';

// Settings: Flavours page.
$string['configtitleflavours'] = 'Flavours (Variantes)';
$string['flavoursactivityiconcoloradministration'] = 'Cor do ícone de atividade para "Administração"';
$string['flavoursactivityiconcoloradministration_help'] = 'Com esta configuração, o flavour sobreporá a cor do ícone de atividade "Administração" configurada na aparência do Boost Union.';
$string['flavoursactivityiconcolorassessment'] = 'Cor do ícone de atividade para "Avaliação"';
$string['flavoursactivityiconcolorassessment_help'] = 'Com esta configuração, o flavour sobreporá a cor do ícone de atividade "Avaliação" configurada na aparência do Boost Union.';
$string['flavoursactivityiconcolorcollaboration'] = 'Cor do ícone de atividade para "Colaboração"';
$string['flavoursactivityiconcolorcollaboration_help'] = 'Com esta configuração, o flavour sobreporá a cor do ícone de atividade "Colaboração" configurada na aparência do Boost Union.';
$string['flavoursactivityiconcolorcommunication'] = 'Cor do ícone de atividade para "Comunicação"';
$string['flavoursactivityiconcolorcommunication_help'] = 'Com esta configuração, o flavour sobreporá a cor do ícone de atividade "Comunicação" configurada na aparência do Boost Union.';
$string['flavoursactivityiconcolorcontent'] = 'Cor do ícone de atividade para "Conteúdo"';
$string['flavoursactivityiconcolorcontent_help'] = 'Com esta configuração, o flavour sobreporá a cor do ícone de atividade "Conteúdo" configurada na aparência do Boost Union.';
$string['flavoursactivityiconcolorinteractivecontent'] = 'Cor do ícone de atividade para "Conteúdo interativo"';
$string['flavoursactivityiconcolorinteractivecontent_help'] = 'Com esta configuração, o flavour sobreporá a cor do ícone de atividade "Conteúdo interativo" configurada na aparência do Boost Union.';
$string['flavoursactivityiconcolorinterface'] = 'Cor do ícone de atividade para "Interface"';
$string['flavoursactivityiconcolorinterface_help'] = 'Com esta configuração, o flavour sobreporá a cor do ícone de atividade "Interface" configurada na aparência do Boost Union.';
$string['flavoursappliesto'] = 'Aplica-se a';
$string['flavoursapplytocategories'] = 'Aplicar a categorias de cursos';
$string['flavoursapplytocategories_help'] = 'Aqui você define se este flavour deve ser aplicado a categorias de cursos.';
$string['flavoursapplytocategories_ids'] = 'Categorias de cursos';
$string['flavoursapplytocategories_ids_help'] = 'Aqui você define uma ou mais categorias de cursos às quais este flavour deve ser aplicado. Assim que a página renderizada estiver dentro de uma das categorias configuradas, o flavour será aplicado.';
$string['flavoursapplytocohorts'] = 'Aplicar a coortes';
$string['flavoursapplytocohorts_help'] = 'Aqui você define se este flavour deve ser aplicado a coortes.';
$string['flavoursapplytocohorts_ids'] = 'Coortes';
$string['flavoursapplytocohorts_ids_help'] = 'Aqui você define uma ou mais coortes às quais este flavour deve ser aplicado. Assim que o usuário for membro de uma das coortes configuradas, o flavour será aplicado.<br /><br />Observe que, se você definir mais de uma coorte, o usuário não precisa pertencer a todas elas ao mesmo tempo.<br /><br />Observe também que, no estado atual de implementação, as coortes de categoria são tratadas como coortes de sistema.';
$string['flavoursbackgroundimage'] = 'Imagem de fundo';
$string['flavoursbackgroundimage_help'] = 'Com esta configuração, o flavour sobreporá a imagem de fundo configurada na aparência do Boost Union.';
$string['flavoursbackgroundimageposition'] = 'Posição da imagem de fundo';
$string['flavoursbackgroundimageposition_help'] = 'Com esta configuração, o flavour sobreporá a posição da imagem de fundo configurada na aparência do Boost Union.';
$string['flavoursbacktooverview'] = 'Voltar para a visão geral dos flavours';
$string['flavoursbootstrapcolordanger'] = 'Cor do Bootstrap para "Perigo"';
$string['flavoursbootstrapcolordanger_help'] = 'Com esta configuração, o flavour sobreporá a cor de "perigo" do Bootstrap configurada na aparência do Boost Union.';
$string['flavoursbootstrapcolorinfo'] = 'Cor do Bootstrap para "Informação"';
$string['flavoursbootstrapcolorinfo_help'] = 'Com esta configuração, o flavour sobreporá a cor de "informação" do Bootstrap configurada na aparência do Boost Union.';
$string['flavoursbootstrapcolorsuccess'] = 'Cor do Bootstrap para "Sucesso"';
$string['flavoursbootstrapcolorsuccess_help'] = 'Com esta configuração, o flavour sobreporá a cor de "sucesso" do Bootstrap configurada na aparência do Boost Union.';
$string['flavoursbootstrapcolorwarning'] = 'Cor do Bootstrap para "Aviso"';
$string['flavoursbootstrapcolorwarning_help'] = 'Com esta configuração, o flavour sobreporá a cor de "aviso" do Bootstrap configurada na aparência do Boost Union.';
$string['flavoursbrandcolor'] = 'Cor primária da marca';
$string['flavoursbrandcolor_help'] = 'Com esta configuração, o flavour sobreporá a cor primária da marca configurada na aparência do Boost Union.';
$string['flavourslinkcolor'] = 'Cor da marca para links';
$string['flavourslinkcolor_help'] = 'Com esta configuração, o flavour sobreporá a cor dos links configurada na aparência do Boost Union.';
$string['flavoursbuttonbrandcolor'] = 'Cor da marca para botões';
$string['flavoursbuttonbrandcolor_help'] = 'Com esta configuração, o flavour sobreporá a cor dos botões configurada na aparência do Boost Union.';
$string['flavoursbrandedgraytones'] = 'Usar tons de cinza com a cor da marca';
$string['flavoursbrandedgraytones_help'] = 'Com esta configuração, o flavour sobreporá a configuração de tons de cinza da marca definida na aparência do Boost Union.';
$string['flavourscreateflavour'] = 'Criar flavour';
$string['flavourscustomscss'] = 'SCSS bruto';
$string['flavourscustomscss_help'] = 'Com esta configuração, você pode escrever SCSS personalizado para o flavour. Ele será anexado à pilha de código CSS enviada ao navegador assim que o flavour for aplicado.';
$string['flavourscustomscsspre'] = 'SCSS inicial bruto';
$string['flavourscustomscsspre_help'] = 'Com esta configuração, você pode escrever SCSS inicial personalizado para o flavour. Ele será usado na compilação do código CSS assim que o flavour for aplicado.';
$string['flavoursdelete'] = 'Excluir';
$string['flavoursdeleteflavour'] = 'Excluir flavour';
$string['flavoursdeleteconfirmation'] = 'Deseja realmente excluir o flavour <em>{$a}</em>?';
$string['flavoursdescription'] = 'Descrição';
$string['flavoursdescription_help'] = 'A descrição do flavour é usada apenas internamente para identificar o flavour na listagem.';
$string['flavoursedit'] = 'Editar';
$string['flavourseditflavour'] = 'Editar flavour';
$string['flavoursfavicon'] = 'Favicon';
$string['flavoursfavicon_help'] = 'Com esta configuração, o flavour sobreporá o favicon configurado na aparência do Boost Union.';
$string['flavoursfootnote'] = 'Nota de rodapé';
$string['flavoursfootnote_help'] = 'Com esta configuração, o flavour sobreporá a nota de rodapé configurada no conteúdo do Boost Union.';
$string['flavoursfooterpopovercontent'] = 'Conteúdo adicional no {$a} do popover do rodapé';
$string['flavoursfooterpopovercontent_help'] = 'Com esta configuração, o flavour sobreporá o conteúdo adicional no {$a} do popover do rodapé configurado nas configurações de conteúdo do Boost Union.';
$string['flavoursfooterpopovercontent_beginning'] = 'início';
$string['flavoursfooterpopovercontent_end'] = 'final';
$string['flavoursflavours'] = 'Flavours (Variantes)';
$string['flavoursgeneralsettings'] = 'Configurações gerais';
$string['flavoursincludesubcategories'] = 'Incluir subcategorias';
$string['flavoursincludesubcategories_help'] = 'Se marcado, o flavour também será aplicado às subcategorias das categorias selecionadas.';
$string['flavourslogo'] = 'Logotipo';
$string['flavourslogo_help'] = 'Com esta configuração, o flavour sobreporá o logotipo configurado na aparência do Boost Union.';
$string['flavourslogocompact'] = 'Logotipo compacto';
$string['flavourslogocompact_help'] = 'Com esta configuração, o flavour sobreporá o logotipo compacto configurado na aparência do Boost Union.';
$string['flavoursnavbarcolor'] = 'Cor da barra de navegação';
$string['flavoursnavbarcolor_help'] = 'Com esta configuração, o flavour sobreporá a cor da barra de navegação configurada na aparência do Boost Union.';
$string['flavoursnavbartint'] = 'Tonalidade da barra de navegação';
$string['flavoursnavbartint_help'] = 'Com esta configuração, o flavour sobreporá a tonalidade da barra de navegação configurada na aparência do Boost Union. Esta configuração só tem efeito se a cor da barra de navegação estiver definida como uma das opções \'Barra de navegação colorida\'.';
$string['flavoursnotificationcreated'] = 'O flavour foi criado com sucesso';
$string['flavoursnotificationdeleted'] = 'O flavour foi excluído com sucesso';
$string['flavoursnotificationedited'] = 'O flavour foi editado com sucesso';
$string['flavoursnothingtodisplay'] = 'Ainda não há flavours criados. Crie seu primeiro flavour para começar.';
$string['flavoursoverview_desc'] = '<p>Os flavours do Boost Union oferecem a possibilidade de sobrepor configurações específicas de aparência (look & feel) do Moodle em contextos específicos. Nesta página, você pode criar e gerenciar flavours.</p><p>Dentro de cada flavour, você define se ele deve ser aplicado a categorias de cursos ou coortes específicas. Em seguida, durante a renderização de cada página do Moodle, o Boost Union verifica se algum flavour se aplica. Observe que, para cada página, apenas o primeiro flavour correspondente na lista é aplicado e os restantes são ignorados. Portanto, a ordem dos flavours nesta página é fundamental.</p><p>Observe também que, após cada alteração no conjunto de flavours, o cache do tema é purgado. Isso é necessário para garantir que todos os ativos sejam entregues atualizados ao navegador.</p>';
$string['flavourspreview'] = 'Pré-visualização';
$string['flavourspreviewflavour'] = 'Pré-visualizar flavour';
$string['flavourspreviewblindtext'] = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Nunc id cursus metus aliquam eleifend mi in nulla. Felis imperdiet proin fermentum leo vel orci porta. Sed nisi lacus sed viverra tellus in hac habitasse. Vivamus arcu felis bibendum ut. Nisi porta lorem mollis aliquam ut porttitor. Odio euismod lacinia at quis risus sed vulputate odio. Sed felis eget velit aliquet sagittis id consectetur purus. Nec ullamcorper sit amet risus nullam eget. Pellentesque sit amet porttitor eget dolor. Cursus mattis molestie a iaculis at erat pellentesque.';
$string['flavourstitle'] = 'Título';
$string['flavourstitle_help'] = 'O título do flavour é usado apenas internamente para documentar o flavour na listagem.';

// Settings: SCSS snippets page.
$string['configtitlesnippets'] = 'Snippets SCSS';

// Settings: Overview tab.
$string['snippetsshowthecode'] = 'Mostrar o código SCSS';
$string['snippetscreator'] = 'Criador';
$string['snippetsdescription'] = 'Descrição';
$string['snippetsdetails'] = 'Detalhes';
$string['snippetsdetailspreview'] = 'Pré-visualização';
$string['snippetsdisable'] = 'Desativar';
$string['snippetsenable'] = 'Ativar';
$string['snippetsgoal'] = 'Objetivo';
$string['snippetsgoalaccessibility'] = 'Acessibilidade';
$string['snippetsgoalbugfix'] = 'Correção de bug';
$string['snippetsgoaldevsonly'] = 'Apenas para desenvolvedores';
$string['snippetsgoaleaseofuse'] = 'Facilidade de uso';
$string['snippetsgoaleyecandy'] = 'Aprimoramento visual (Eye candy)';
$string['snippetsnothingtodisplay'] = 'Não há snippets SCSS disponíveis para uso. Acesse a aba de configurações e habilite os snippets SCSS integrados ou envie seus próprios snippets SCSS.';
$string['snippetsoverview'] = 'Visão geral';
$string['snippetsoverview_desc'] = 'Os snippets SCSS do Boost Union oferecem a possibilidade de adicionar pequenas (ou médias) quantidades de SCSS ao site Moodle. Isso pode ser especialmente útil para corrigir pequenas falhas visuais no núcleo do Moodle ou adicionar toques estéticos refinados ao seu site.';
$string['snippetsoverview_notes'] = 'Para usar os snippets SCSS, leia estas instruções básicas:';
$string['snippetsoverview_notes1'] = 'Os snippets SCSS podem vir de várias fontes. Você habilita e configura cada fonte na aba \'Configurações\'. Assim que habilitar pelo menos uma fonte, você verá a lista de snippets aqui.';
$string['snippetsoverview_notes2'] = 'Os snippets SCSS são adicionados à pilha SCSS um após o outro. Portanto, a ordem dos snippets nesta página é essencial.';
$string['snippetsoverview_notes3'] = 'Após cada alteração feita nesta página, o cache do tema é purgado. Isso é necessário para garantir que o código SCSS compilado e enviado ao navegador esteja atualizado, o que pode levar alguns segundos.';
$string['snippetsscope'] = 'Escopo';
$string['snippetsscopecourse'] = 'Curso';
$string['snippetsscopedashboard'] = 'Painel';
$string['snippetsscopesitehome'] = 'Página inicial do site';
$string['snippetsscopeglobal'] = 'Global';
$string['snippetsshowdetails'] = 'Mostrar detalhes';
$string['snippetssnippets'] = 'Snippets SCSS';
$string['snippetssource'] = 'Fonte';
$string['snippetssourcetheme_boost_union'] = 'Integrado no Boost Union';
$string['snippetssourceuploaded'] = 'Enviado';
$string['snippetstestedon'] = 'Testado em';
$string['snippetstitle'] = 'Título';
$string['snippetstrackerissue'] = 'Issue no Tracker';
$string['snippetsusagenote'] = 'Nota de uso';

// Settings: Settings tab.
$string['snippetssettings'] = 'Configurações';
// ... Section: Built-in snippets.
$string['snippetsbuiltinsnippetsheading'] = 'Snippets integrados';
// ... ... Setting: Enable built-in snippets.
$string['enablebuiltinsnippets'] = 'Habilitar snippets integrados';
$string['enablebuiltinsnippets_desc'] = 'Com esta configuração, você pode habilitar ou desabilitar os snippets SCSS integrados fornecidos com o código do Boost Union. Se desativar esta configuração, todos os snippets integrados serão ignorados e nunca adicionados à pilha de SCSS.';
// ... Section: Uploaded snippets.
$string['snippetsuploadedsnippetsheading'] = 'Snippets enviados';
$string['snippetsuploadedsnippetsheading_desc'] = 'Além dos snippets SCSS integrados mantidos oficialmente pela equipe do Boost Union, existe o <a href="{$a}" target="_blank">repositório de snippets SCSS no GitHub</a> que serve como um hub comunitário. Encontre instruções para usar snippets comunitários e modelos para criar seus próprios snippets no repositório.';
// ... ... Setting: Enable uploaded snippets.
$string['enableuploadedsnippets'] = 'Habilitar snippets enviados';
$string['enableuploadedsnippets_desc'] = 'Com esta configuração, você pode habilitar ou desabilitar o envio de snippets SCSS aqui nas configurações do Boost Union. Se desativar, o envio de snippets não será possível e todos os snippets enviados anteriormente serão ignorados e nunca adicionados à pilha de SCSS.';
// ... ... Setting: Upload snippets.
$string['uploadedsnippets'] = 'Enviar snippets';
$string['uploadedsnippets_desc'] = 'Você pode enviar arquivos de snippets SCSS individuais ou um arquivo compactado ZIP contendo vários snippets SCSS – o arquivo ZIP será extraído automaticamente e os snippets contidos ficarão disponíveis nesta área de arquivos como itens individuais.';

// Settings: Smart menus page.
$string['smartmenus'] = 'Menus inteligentes (Smart menus)';
$string['error:smartmenusmenuitemnotfound'] = 'Item do menu inteligente não encontrado';
$string['error:smartmenusmenunotfound'] = 'Menu inteligente não encontrado';
$string['smartmenus_desc'] = '<p>Os menus inteligentes permitem que os administradores do site criem menus personalizáveis que podem ser colocados em diferentes locais do site, como o menu principal do site, o menu móvel inferior e o menu do usuário. Os menus podem ser configurados para exibir diferentes tipos de conteúdo, incluindo links para outras páginas ou recursos, links de categorias ou links de perfil de usuário.</p><p>Os administradores do site podem criar um novo menu e especificar os itens do menu e as configurações de exibição. O administrador também pode escolher onde o menu será exibido no site e se ele deve ser visível para todos os usuários ou apenas para determinados papéis de usuário.</p>';
$string['smartmenusbycohort'] = 'Por coorte';
$string['smartmenusbycohort_help'] = 'Restringir a visibilidade com base nas coortes do usuário.';
$string['smartmenusbydate'] = 'Por data';
$string['smartmenusbydatefrom'] = 'De';
$string['smartmenusbydatefrom_help'] = 'Restringir a visibilidade antes que a data especificada seja atingida';
$string['smartmenusbydateuntil'] = 'Até';
$string['smartmenusbydateuntil_help'] = 'Restringir a visibilidade depois que a data especificada for atingida';
$string['smartmenusbylanguage'] = 'Por idioma';
$string['smartmenusbylanguage_help'] = 'Restringir a visibilidade com base no idioma do usuário';
$string['smartmenusbyrole'] = 'Por papel';
$string['smartmenusbyrole_help'] = 'Restringir a visibilidade com base nos papéis do usuário.';
$string['smartmenusbyadmin'] = 'Exibir para';
$string['smartmenusbyadmin_help'] = 'Restringir a visibilidade com base no fato de o usuário ser um administrador do site ou não.';
$string['smartmenusbyadmin_all'] = 'Todos os usuários';
$string['smartmenusbyadmin_admins'] = 'Apenas administradores do site';
$string['smartmenusbyadmin_nonadmins'] = 'Apenas não-administradores';
$string['smartmenusdynamiccoursescompletionstatus'] = 'Estado de conclusão';
$string['smartmenusdynamiccoursescompletionstatus_help'] = 'A lista de itens de menu de cursos dinâmicos conterá todos os cursos do usuário que correspondem ao estado de conclusão selecionado. Por exemplo, se você selecionar \'Em andamento\', a lista conterá apenas cursos nos quais o usuário está trabalhando no momento.';
$string['smartmenusdynamiccoursescompletionstatuscompleted'] = 'Concluído';
$string['smartmenusdynamiccoursescompletionstatusenrolled'] = 'Inscrito';
$string['smartmenusdynamiccoursescompletionstatusinprogress'] = 'Em andamento';
$string['smartmenusdynamiccoursescoursecategory'] = 'Categoria de curso';
$string['smartmenusdynamiccoursescoursecategory_help'] = 'A lista de itens de menu de cursos dinâmicos conterá todos os cursos das categorias de curso selecionadas.';
$string['smartmenusdynamiccoursescoursecategorysubcats'] = 'Incluir subcategorias';
$string['smartmenusdynamiccoursescoursecategorysubcats_help'] = 'Se marcado, o menu de cursos dinâmicos também conterá todos os cursos das subcategorias das categorias de curso selecionadas.';
$string['smartmenusdynamiccoursesdaterange'] = 'Intervalo de datas';
$string['smartmenusdynamiccoursesdaterange_help'] = 'A lista de itens de menu de cursos dinâmicos conterá todos os cursos que se enquadram no intervalo de datas selecionado.';
$string['smartmenusdynamiccoursesdaterangefuture'] = 'Futuro';
$string['smartmenusdynamiccoursesdaterangepast'] = 'Passado';
$string['smartmenusdynamiccoursesdaterangepresent'] = 'Presente';
$string['smartmenusdynamiccoursesenrolmentrole'] = 'Papel de inscrição';
$string['smartmenusdynamiccoursesenrolmentrole_help'] = 'A lista de itens de menu de cursos dinâmicos conterá todos os cursos onde o usuário está inscrito com o papel selecionado.';
$string['smartmenusdynamiccoursesstarredcourses'] = 'Cursos favoritos';
$string['smartmenusdynamiccoursesstarredcourses_help'] = 'Escolha se o menu dinâmico de cursos deve mostrar todos os cursos ou apenas os cursos favoritados.<br />Se você selecionar o modo de apenas favoritos, poderá escolher a atualização da lista no lado do servidor.<br />A atualização no lado do servidor é mais segura, mas mais lenta: a lista é atualizada de forma confiável a cada carregamento de página mesmo sem JavaScript e em casos raros, mas isso pode desacelerar a geração da página. A atualização no lado do cliente é mais rápida, mas mais frágil: a lista é armazenada em cache no servidor e atualizada via JavaScript baseada em eventos do navegador quando o usuário favorita/desfavorita um curso.';
$string['smartmenusdynamiccoursesstarredcoursesall'] = 'Exibir todos os cursos';
$string['smartmenusdynamiccoursesstarredcoursesonly'] = 'Exibir apenas cursos favoritos (atualização no servidor - mais seguro, mas mais lento)';
$string['smartmenusdynamiccoursesstarredcoursesonlyclient'] = 'Exibir apenas cursos favoritos (atualização no cliente - mais rápido, mas mais frágil)';
$string['smartmenusexperimental'] = 'Atenção: A funcionalidade de menus inteligentes está totalmente utilizável no estado atual de implementação, mas deve ser <em>considerada experimental</em> devido ao grande número de combinações de configurações que ainda podem causar comportamentos inesperados. Por isso, teste seus menus inteligentes minuciosamente. Se encontrar algum problema, relate no <a href="https://github.com/moodle-an-hochschulen/moodle-theme_boost_union/issues">GitHub</a> com passos claros para reproduzir.';
$string['smartmenusgeneralsectionheader'] = 'Configurações gerais';
$string['smartmenusmenuaddnewitem'] = 'Adicionar item de menu';
$string['smartmenusmenucardform'] = 'Formato do cartão';
$string['smartmenusmenucardform_help'] = 'Selecione o formato do cartão para menus no estilo cartão, escolhendo entre quadrado, retrato, paisagem ou largura total.';
$string['smartmenusmenucardformfullwidth'] = 'Largura total';
$string['smartmenusmenucardformlandscape'] = 'Paisagem';
$string['smartmenusmenucardformportrait'] = 'Retrato';
$string['smartmenusmenucardformsquare'] = 'Quadrado';
$string['smartmenusmenucardoverflowbehavior'] = 'Comportamento de estouro de cartão';
$string['smartmenusmenucardoverflowbehavior_help'] = 'Selecione como o menu deve se comportar quando exceder o container, escolhendo entre exibir uma barra de rolagem ou quebrar os itens excedentes.';
$string['smartmenusmenucardoverflowbehaviornowrap'] = 'Não quebrar (Sem quebra de linha)';
$string['smartmenusmenucardoverflowbehaviorwrap'] = 'Quebrar linha';
$string['smartmenusmenucardsize'] = 'Tamanho do cartão';
$string['smartmenusmenucardsize_help'] = 'Selecione o tamanho do cartão para menus no estilo cartão, escolhendo entre minúsculo, pequeno, médio ou grande.';
$string['smartmenusmenucardsizelarge'] = 'Grande';
$string['smartmenusmenucardsizemedium'] = 'Médio';
$string['smartmenusmenucardsizesmall'] = 'Pequeno';
$string['smartmenusmenucardsizetiny'] = 'Minúsculo';
$string['smartmenusmenucreate'] = 'Criar menu';
$string['smartmenusmenucreatesuccess'] = 'Menu inteligente criado com sucesso';
$string['smartmenusmenucssclass'] = 'Classe CSS';
$string['smartmenusmenucssclass_help'] = 'Insira uma classe CSS para o menu. Isso pode ser usado para aplicar estilização personalizada ao menu.';
$string['smartmenusmenudeleteconfirm'] = 'Tem certeza de que deseja excluir este menu dos menus inteligentes?';
$string['smartmenusmenudeletesuccess'] = 'Menu inteligente excluído com sucesso';
$string['smartmenusmenudescription'] = 'Descrição';
$string['smartmenusmenudescription_help'] = 'A descrição do menu. Será usada principalmente como documentação interna, mas você também pode exibi-la no menu usando a opção \'Mostrar descrição\'.';
$string['smartmenusmenuduplicate'] = 'Duplicar menu e seus itens';
$string['smartmenusmenuduplicatesuccess'] = 'Menu e seus itens duplicados com sucesso';
$string['smartmenusmenuedit'] = 'Editar menu';
$string['smartmenusmenueditsuccess'] = 'Menu inteligente atualizado com sucesso';
$string['smartmenusmenuitemcardappearanceheader'] = 'Aparência do cartão';
$string['smartmenusmenuitemcardbackgroundcolor'] = 'Cor de fundo do cartão';
$string['smartmenusmenuitemcardbackgroundcolor_help'] = 'Selecione a cor de fundo para o cartão do item de menu';
$string['smartmenusmenuitemcardimage'] = 'Imagem do cartão';
$string['smartmenusmenuitemcardimage_help'] = 'Selecione uma imagem para exibir ao lado do título do item de menu no cartão.';
$string['smartmenusmenuitemcardimagealt'] = 'Texto alternativo (alt) da imagem do cartão';
$string['smartmenusmenuitemcardimagealt_help'] = 'O texto alternativo para a imagem do cartão deste item de menu. Você pode usar o marcador {menutitle} para inserir o título do item de menu configurado em seu próprio texto alternativo. Se você deixar este campo completamente vazio, o texto do item de menu será usado automaticamente como texto alternativo.';
$string['smartmenusmenuitemcardtextcolor'] = 'Cor do texto do cartão';
$string['smartmenusmenuitemcardtextcolor_help'] = 'Selecione a cor do texto para o cartão do item de menu.';
$string['smartmenusmenuitemcreate'] = 'Criar item de menu';
$string['smartmenusmenuitemcreatesuccess'] = 'Item de menu inteligente criado com sucesso';
$string['smartmenusmenuitemcssclass'] = 'Classe CSS';
$string['smartmenusmenuitemcssclass_help'] = 'Insira uma classe CSS para o item de menu. Isso pode ser usado para aplicar estilização personalizada ao item de menu.';
$string['smartmenusmenuitemdeleteconfirm'] = 'Tem certeza de que deseja excluir este item de menu do menu inteligente?';
$string['smartmenusmenuitemdeletesuccess'] = 'Item de menu inteligente excluído com sucesso';
$string['smartmenusmenuitemdisplayallcourses'] = 'Exibir cursos ocultos';
$string['smartmenusmenuitememail'] = 'Para';
$string['smartmenusmenuitememail_help'] = 'Endereço(s) de e-mail do destinatário principal para o link mailto. Separe múltiplos endereços com vírgulas. Não inclua o prefixo \'mailto:\'.';
$string['smartmenusmenuitememail_required'] = 'Obrigatório – Insira pelo menos um endereço de e-mail válido sem o prefixo \'mailto:\'.';
$string['smartmenusmenuitememail_invalid'] = 'Insira apenas endereços de e-mail válidos, separados por vírgula se houver mais de um.';
$string['smartmenusmenuitememail_cc'] = 'Cc (Cópia)';
$string['smartmenusmenuitememail_cc_help'] = 'Endereço(s) opcional(is) de cópia (Cc), separados por vírgula. Eles serão adicionados ao link mailto como cabeçalho Cc.';
$string['smartmenusmenuitememail_bcc'] = 'Cco (Cópia oculta)';
$string['smartmenusmenuitememail_bcc_help'] = 'Endereço(s) opcional(is) de cópia oculta (Cco/Bcc), separados por vírgula. Eles serão adicionados ao link mailto como cabeçalho Bcc.';
$string['smartmenusmenuitememail_subject'] = 'Assunto';
$string['smartmenusmenuitememail_subject_help'] = 'Linha de assunto padrão opcional para a mensagem composta. Será codificada em URL no link mailto.';
$string['smartmenusmenuitememail_body'] = 'Corpo da mensagem';
$string['smartmenusmenuitememail_body_help'] = 'Corpo da mensagem padrão opcional. Será codificado em URL no link mailto (incluindo quebras de linha).';
$string['smartmenusmenuitemhidehiddencourses'] = 'Ocultar cursos ocultos';
$string['smartmenusmenuitemhiddencoursessorting_help'] = 'Escolha como os cursos ocultos devem ser ordenados na lista de cursos dos itens de menu dinâmico de cursos.';
$string['smartmenusmenuitemhiddencoursessorting'] = 'Ordenação de cursos ocultos';
$string['smartmenusmenuitemhiddencoursesortingend'] = 'Exibir cursos ocultos no final da lista de cursos';
$string['smartmenusmenuitemhiddencoursesortingtogether'] = 'Ordenar cursos ocultos e visíveis juntos';
$string['smartmenusmenuitemlistsort'] = 'Ordenação da lista de cursos';
$string['smartmenusmenuitemlistsort_help'] = 'A lista de cursos será ordenada pelo critério e ordem selecionados. Escolha entre nome completo, nome breve, ID do curso e número de ID do curso como critérios em combinação com a ordem ascendente ou descendente.';
$string['smartmenusmenuitemlistsortfullnameasc'] = 'Nome completo do curso (crescente)';
$string['smartmenusmenuitemlistsortfullnamedesc'] = 'Nome completo do curso (decrescente)';
$string['smartmenusmenuitemlistsortshortnameasc'] = 'Nome breve do curso (crescente)';
$string['smartmenusmenuitemlistsortshortnamedesc'] = 'Nome breve do curso (decrescente)';
$string['smartmenusmenuitemlistsortcourseidasc'] = 'ID do curso (crescente)';
$string['smartmenusmenuitemlistsortcourseiddesc'] = 'ID do curso (decrescente)';
$string['smartmenusmenuitemlistsortcourseidnumberasc'] = 'Número de identificação do curso (crescente)';
$string['smartmenusmenuitemlistsortcourseidnumberdesc'] = 'Número de identificação do curso (decrescente)';
$string['smartmenusmenuitemdisplayfield'] = 'Apresentação do nome do curso (1ª linha)';
$string['smartmenusmenuitemdisplayfield_help'] = 'O nome do curso que será usado como título dos itens de menu de cursos dinâmicos. Escolha entre nome completo do curso, nome breve do curso, um campo personalizado do curso ou uma combinação desses. Se você escolher um campo personalizado de curso, deverá selecionar também o campo específico a ser exibido.';
$string['smartmenusmenuitemdisplayfieldcoursefullname'] = 'Nome completo do curso';
$string['smartmenusmenuitemdisplayfieldcourseshortname'] = 'Nome breve do curso';
$string['smartmenusmenuitemdisplayfieldcustomfield'] = 'Campo personalizado do curso';
$string['smartmenusmenuitemdisplayfieldfullnamecustomfield'] = 'Nome completo do curso (Campo personalizado)';
$string['smartmenusmenuitemdisplayfieldfullnameshortname'] = 'Nome completo do curso (Nome breve)';
$string['smartmenusmenuitemdisplayfieldshortnamecustomfield'] = 'Nome breve do curso (Campo personalizado)';
$string['smartmenusmenuitemdisplayfieldshortnamefullname'] = 'Nome breve do curso (Nome completo)';
$string['smartmenusmenuitemdisplayfieldsecond'] = 'Apresentação do nome do curso (2ª linha)';
$string['smartmenusmenuitemdisplayfieldsecond_help'] = 'Uma segunda linha que será apresentada abaixo do nome do curso de um item de menu de cursos dinâmicos. A segunda linha é exibida em um tamanho de fonte menor. Escolha entre nome completo do curso, nome breve do curso ou campo personalizado do curso. Se você escolher um campo personalizado de curso, deverá selecionar também o campo específico a ser exibido.';
$string['smartmenusmenuitemdisplayfieldsecondnone'] = '-- Sem segunda linha --';
$string['smartmenusmenuitemdisplayfieldcustomfieldfirst'] = 'Campo personalizado do curso (1ª linha)';
$string['smartmenusmenuitemdisplayfieldcustomfieldfirst_help'] = 'Selecione o campo personalizado do curso que deve ser exibido como parte do nome do curso na primeira linha do item de menu de cursos dinâmicos.';
$string['smartmenusmenuitemdisplayfieldcustomfieldsecond'] = 'Campo personalizado do curso (2ª linha)';
$string['smartmenusmenuitemdisplayfieldcustomfieldsecond_help'] = 'Selecione o campo personalizado do curso que deve ser exibido como parte do nome do curso na segunda linha do item de menu de cursos dinâmicos.';
$string['smartmenusmenuitemdisplayoptions'] = 'Apresentação do título';
$string['smartmenusmenuitemdisplayoptions_help'] = 'Escolha como você deseja que o título do item de menu seja exibido.';
$string['smartmenusmenuitemdisplayoptionshidetitle'] = 'Ocultar texto do título e mostrar apenas o ícone (em todos os dispositivos)';
$string['smartmenusmenuitemdisplayoptionshidetitlemobile'] = 'Ocultar texto do título e mostrar apenas o ícone (em dispositivos móveis)';
$string['smartmenusmenuitemdisplayoptionsshowtitleicon'] = 'Exibir texto e ícone como título';
$string['smartmenusmenuitemdisplayonlyvisiblecourses'] = 'Exibição de cursos ocultos';
$string['smartmenusmenuitemdisplayonlyvisiblecourses_help'] = 'Se ativado, a lista de cursos não exibirá cursos ocultos em nenhum menu inteligente, mesmo para administradores e usuários que possuam a permissão moodle/course:viewhiddencourses no curso';
$string['smartmenusmenuitemduplicate'] = 'Duplicar item de menu';
$string['smartmenusmenuitemduplicatesuccess'] = 'Item de menu duplicado com sucesso';
$string['smartmenusmenuitemedit'] = 'Editar item de menu';
$string['smartmenusmenuitemeditsuccess'] = 'Item de menu inteligente atualizado com sucesso';
$string['smartmenusmenuitemicon'] = 'Ícone';
$string['smartmenusmenuitemicon_help'] = 'O ícone a ser exibido ao lado do título do item de menu.<br /><br />Você pode selecionar um ícone da biblioteca de ícones do núcleo do Moodle ou usar um ícone do FontAwesome. Há uma diferença importante:<ul><li>Ícones do núcleo do Moodle:<br />O Moodle define seus ícones como "ícones pix" e mapeia ícones do FontAwesome para eles. O ícone específico mapeado pode não ser estável para sempre e pode mudar em versões futuras do Moodle. Além disso, alguns ícones vêm com cores Bootstrap aplicadas.</li><li>Ícones FontAwesome:<br />São usados como estão e sua apresentação permanecerá estável em versões futuras do Moodle.</li></ul>Em caso de dúvida, prefira usar um ícone FontAwesome.';
$string['smartmenusmenuitemicon_placeholder'] = 'Escolher ícone';
$string['smartmenusmenuitemicon_noicon'] = 'Nenhum ícone selecionado';
$string['smartmenusmenuitemicon_sourcecore'] = 'Núcleo do Moodle';
$string['smartmenusmenuitemicon_sourcefablank'] = 'Ícone em branco do FontAwesome';
$string['smartmenusmenuitemicon_sourcefasolid'] = 'FontAwesome Sólido';
$string['smartmenusmenuitemicon_sourcefabrand'] = 'FontAwesome Marcas (Brands)';
$string['smartmenusmenuitemicon_ajaxtoomanyicons'] = 'Muitos ícones ({$a}) para exibir. Por favor, refine sua pesquisa.';
$string['smartmenusmenuitemlinktarget'] = 'Destino do link';
$string['smartmenusmenuitemlinktarget_help'] = 'O destino para o link do item de menu. O link abrirá neste destino quando clicado (ou seja, na mesma janela ou em uma nova aba).';
$string['smartmenusmenuitemlinktargetnewtab'] = 'Nova aba';
$string['smartmenusmenuitemlinktargetsamewindow'] = 'Mesma janela';
$string['smartmenusmenuitemmode'] = 'Modo do item de menu';
$string['smartmenusmenuitemmode_help'] = '<p>Selecione o modo como o item de menu deve ser exibido dentro do menu.</p><ul><li>Em linha (Inline): O item é exibido como um item normal dentro do menu. Esta é a opção padrão.</li><li>Submenu: O item é exibido como um item de submenu, que pode ser expandido ou recolhido ao clicar no item pai. Este modo é útil para criar um terceiro nível de navegação e para itens de menu dinâmicos de cursos, onde as listas de cursos podem ser exibidas como submenus deste item.</li></ul>';
$string['smartmenusmenuitemnothingtodisplay'] = 'Ainda não há itens adicionados a este menu inteligente. Por favor, adicione um item a este menu.';
$string['smartmenusmenuitemorder'] = 'Ordem';
$string['smartmenusmenuitemorder_help'] = 'Reorganize a posição do item, se necessário. Todos os itens no menu serão ordenados por este valor de ordem.';
$string['smartmenusmenuitempresentationheader'] = 'Apresentação do item de menu';
$string['smartmenusmenuitemresponsive'] = 'Ocultação responsiva';
$string['smartmenusmenuitemresponsive_help'] = 'Ao marcar qualquer uma dessas opções, o item de menu será ocultado em dispositivos com o tamanho de tela correspondente.';
$string['smartmenusmenuitemresponsivedesktop'] = 'Desktop';
$string['smartmenusmenuitemresponsivemobile'] = 'Dispositivos móveis';
$string['smartmenusmenuitemresponsivetablet'] = 'Tablet';
$string['smartmenusmenuitemrestriction'] = 'Regras de acesso';
$string['smartmenusmenuitems'] = 'Itens de menu';
$string['smartmenusmenuitemstructureheader'] = 'Estrutura do item de menu';
$string['smartmenusmenuitemtextcount'] = 'Número de palavras para o nome completo do curso (1ª linha)';
$string['smartmenusmenuitemtextcount_help'] = 'Especifique o número máximo de palavras a serem exibidas do nome completo do curso nos itens de menu de cursos dinâmicos. Se você deixar este campo vazio, o nome completo será exibido na íntegra.';
$string['smartmenusmenuitemtextcountsecond'] = 'Número de palavras para o nome completo do curso (2ª linha)';
$string['smartmenusmenuitemtextposition'] = 'Posição do texto do cartão';
$string['smartmenusmenuitemtextposition_help'] = '<p>Selecione a posição do texto do item de menu em relação à imagem do cartão, escolhendo entre abaixo da imagem, sobreposição superior e sobreposição inferior.</p><ul><li>Sobreposição superior: Exibe o título do item de menu sobre a imagem na parte superior do cartão.</li><li>Sobreposição inferior: Exibe o título do item de menu sobre a imagem na parte inferior do cartão.</li><li>Abaixo da imagem: Exibe o título do item de menu abaixo da imagem do cartão.</li></ul>';
$string['smartmenusmenuitemtextpositionbelowimage'] = 'Abaixo da imagem';
$string['smartmenusmenuitemtextpositionoverlaybottom'] = 'Sobreposição inferior';
$string['smartmenusmenuitemtextpositionoverlaytop'] = 'Sobreposição superior';
$string['smartmenusmenuitemtitle'] = 'Título';
$string['smartmenusmenuitemtitle_help'] = 'O título do menu. Este será usado como o rótulo deste item de menu.';
$string['smartmenusmenuitemtooltip'] = 'Dica de contexto (Tooltip)';
$string['smartmenusmenuitemtooltip_help'] = 'A dica de contexto (tooltip) que será exibida quando o usuário passar o mouse sobre o item de menu.';
$string['smartmenusmenuitemtype'] = 'Tipo de item de menu';
$string['smartmenusmenuitemtype_help'] = '<p>Selecione o tipo de item de menu que deseja criar, escolhendo entre estático, mailto, cabeçalho, documentação do Moodle, cursos dinâmicos, divisor, estático com marcadores (placeholders) e cabeçalho com marcadores.</p><ul><li>Estático: Um link simples para uma URL fixa.</li><li>Mailto: Abre o cliente de e-mail padrão do usuário para redigir uma mensagem. Você pode definir Para, Cc, Cco, assunto e corpo da mensagem.</li><li>Cabeçalho: Usado para agrupar itens de menu relacionados sob um título comum. Não possui link e não é clicável.</li><li>Separador/Divisor: Exibe uma linha horizontal no menu para separar visualmente grupos de itens.</li><li>Documentação do Moodle: Um link para o artigo correspondente do MoodleDocs, semelhante ao link do MoodleDocs no rodapé.</li><li>Cursos dinâmicos: Exibe uma lista de cursos com base em determinados critérios (categoria, papel de inscrição, status de conclusão ou intervalo de datas).</li><li>Estático (com marcadores): Como o tipo estático, mas o título e a URL podem conter marcadores substituídos dinamicamente no momento da renderização. Esses itens nunca são armazenados em cache.</li><li>Cabeçalho (com marcadores): Como o cabeçalho, mas o título pode conter marcadores. Esses itens nunca são armazenados em cache.</li></ul>';
$string['smartmenusmenuitemplaceholdersinfoheader'] = 'Marcadores disponíveis (Placeholders)';
$string['smartmenusmenuitemplaceholdersinfo'] = '<p>Este é um tipo de item de menu inteligente que suporta marcadores (placeholders). Os seguintes marcadores podem ser usados nos campos de título e URL. Eles serão substituídos por valores específicos do contexto no momento da renderização.</p><ul><li><code>{courseid}</code> &ndash; ID interno do curso atual</li><li><code>{coursefullname}</code> &ndash; Nome completo do curso atual</li><li><code>{courseshortname}</code> &ndash; Nome breve do curso atual</li><li><code>{editingtoggle}</code> &ndash; O valor \'on\' ou \'off\' para alternar o modo de edição (para uso em URLs)</li><li><code>{userid}</code> &ndash; ID interno do usuário autenticado</li><li><code>{userusername}</code> &ndash; Nome de usuário (login) do usuário autenticado</li><li><code>{userfullname}</code> &ndash; Nome completo do usuário autenticado</li><li><code>{pagecontextid}</code> &ndash; ID do contexto da página atual</li><li><code>{pagepath}</code> &ndash; Caminho da URL da página atual</li><li><code>{sesskey}</code> &ndash; Chave da sessão atual (sesskey - para uso em URLs protegidas)</li></ul>';
$string['smartmenusmenuitemtypedocs'] = 'Documentação do Moodle';
$string['smartmenusmenuitemtypedynamiccourses'] = 'Cursos dinâmicos';
$string['smartmenusmenuitemtypeheading'] = 'Cabeçalho';
$string['smartmenusmenuitemtypedivider'] = 'Divisor';
$string['smartmenusmenuitemtypemailto'] = 'Link de e-mail (Mailto)';
$string['smartmenusmenuitemtypemailtowithplaceholders'] = 'Link de e-mail (Mailto, com marcadores)';
$string['smartmenusmenuitemtypestatic'] = 'Estático';
$string['smartmenusmenuitemtypestaticwithplaceholders'] = 'Estático (com marcadores)';
$string['smartmenusmenuitemtypeheadingwithplaceholders'] = 'Cabeçalho (com marcadores)';
$string['smartmenusmenuitemurl'] = 'URL do item de menu';
$string['smartmenusmenuitemurl_help'] = 'A URL do item de menu. Este é o link que será seguido quando o item de menu for clicado. Para o tipo <em>Estático</em>, insira uma URL fixa. Para o tipo <em>Estático (com marcadores)</em>, você pode incluir marcadores que serão substituídos no momento da renderização.';
$string['smartmenusmenulocation'] = 'Local(is) do menu';
$string['smartmenusmenulocation_help'] = '<p>Selecione o(s) local(is) onde deseja que o menu apareça na página:</p><ul><li>A navegação principal fica no topo da página, onde o núcleo do Moodle já exibe Início, Painel, Meus cursos e Administração do site.</li><li>A barra de menu fica localizada acima da navegação principal, no topo da página.</li><li>O menu do usuário pode ser acessado clicando no avatar do usuário na barra de navegação.</li><li>A barra inferior fica na parte inferior da tela e pode ser usada como navegação rápida pelo polegar no mobile para acesso a áreas importantes (Painel, Meus cursos, Início).</li></ul><p>Observe que, ao habilitar a barra inferior, o ícone de menu hambúrguer será substituído pelo logotipo do site, pois os usuários podem alcançar a navegação principal pela barra inferior.</p>';
$string['smartmenusmenulocationbottom'] = 'Barra inferior';
$string['smartmenusmenulocationmain'] = 'Navegação principal';
$string['smartmenusmenulocationmenu'] = 'Barra de menu superior';
$string['smartmenusmenulocationuser'] = 'Menu do usuário';
$string['smartmenusmenumode'] = 'Modo do menu';
$string['smartmenusmenumode_help'] = '<p>Selecione o modo como os itens do menu devem ser exibidos.</p><ul><li>Submenu: Os itens são exibidos como um submenu com o título do menu como nó pai. Esta é a opção padrão.</li><li>Em linha (Inline): Os itens são exibidos diretamente na navegação, um após o outro. Esta opção não é suportada para menus no estilo cartão.</li></ul>';
$string['smartmenusmenumoremenubehavior'] = 'Comportamento do menu \'Mais\'';
$string['smartmenusmenumoremenubehavior_help'] = '<p>Selecione o que deve acontecer se houver muitos menus para caber no local do menu.</p><ul><li>Não alterar nada: Nenhum comportamento específico será forçado, os menus em excesso serão movidos para o menu \'Mais\' automaticamente.</li><li>Forçar no menu mais: Este modo move o menu diretamente para o menu \'Mais\', mesmo que ainda haja espaço.</li><li>Manter fora do menu mais: Este modo mantém o menu fora do menu \'Mais\' pelo maior tempo possível – movendo outros menus subsequentes para o menu \'Mais\' se necessário.</li></ul><p>Esta configuração afeta apenas menus localizados na navegação principal ou na área da barra de menu.</p>';
$string['smartmenusmenumoremenubehaviorforceinto'] = 'Forçar no menu \'Mais\'';
$string['smartmenusmenumoremenubehaviorkeepoutside'] = 'Manter fora do menu \'Mais\'';
$string['smartmenusmenunothingtodisplay'] = 'Ainda não há menus inteligentes criados. Crie seu primeiro menu inteligente para começar.';
$string['smartmenusmenupresentationheader'] = 'Apresentação do menu';
$string['smartmenusmenushowdescription'] = 'Exibir descrição';
$string['smartmenusmenushowdescription_help'] = '<p>Selecione se/como a descrição deve ser exibida no menu, escolhendo entre Nunca, Acima, Abaixo e Ajuda.</p><ul><li>Nunca: Não exibe a descrição no menu e a utiliza apenas internamente. Esta é a opção padrão.</li><li>Acima: Exibe a descrição no topo da lista de itens do menu.</li><li>Abaixo: Exibe a descrição no final da lista de itens do menu.</li><li>Ajuda: Exibe a descrição como um ícone de ajuda próximo à lista de itens do menu.</li></ul>';
$string['smartmenusmenushowdescriptionabove'] = 'Acima';
$string['smartmenusmenushowdescriptionbelow'] = 'Abaixo';
$string['smartmenusmenushowdescriptionhelp'] = 'Ajuda';
$string['smartmenusmenushowdescriptionnever'] = 'Nunca';
$string['smartmenusmenustructureheader'] = 'Estrutura do menu';
$string['smartmenusmenutitle'] = 'Título';
$string['smartmenusmenutitle_help'] = 'O título do menu. Este será usado como o rótulo do nó pai deste menu.';
$string['smartmenusmenutype'] = 'Tipo de apresentação';
$string['smartmenusmenutype_help'] = '<p>Selecione o tipo de apresentação para o menu, escolhendo entre lista e cartão.</p><ul><li>Lista: Um menu de lista é composto por links de texto simples. Esta é a opção padrão.</li><li>Cartão: Um menu de cartão é composto por cartões visuais.</li></ul>';
$string['smartmenusmenutypecard'] = 'Cartão';
$string['smartmenusmenutypelist'] = 'Lista';
$string['smartmenusmodeinline'] = 'Em linha (Inline)';
$string['smartmenusmodesubmenu'] = 'Submenu';
$string['smartmenusnorestrict'] = 'Sem restrição';
$string['smartmenusoperator'] = 'Operador';
$string['smartmenusoperator_help'] = 'Selecione o operador para a condição de coorte (Qualquer uma ou Todas)';
$string['smartmenusrestrictbycohortsheader'] = 'Restringir visibilidade por coortes';
$string['smartmenusrestrictbydateheader'] = 'Restringir visibilidade por data';
$string['smartmenusrestrictbylanguageheader'] = 'Restringir visibilidade por idioma';
$string['smartmenusrestrictbyrolesheader'] = 'Restringir visibilidade por papéis';
$string['smartmenusrestrictbyadminheader'] = 'Restringir visibilidade por status de administrador';
$string['smartmenusrolecontext'] = 'Contexto';
$string['smartmenusrolecontext_help'] = 'Selecione o contexto no qual o papel do usuário deve ser verificado (Qualquer contexto ou apenas contexto do sistema)';
$string['smartmenussavechangesandconfigure'] = 'Salvar e configurar itens';
$string['smartmenussettings'] = 'Configurações de menus inteligentes';

// Settings: Recommendations page.
$string['recommendations'] = 'Recomendações';
$string['recommendations_desc'] = 'O Boost Union tem um desempenho ideal quando toda a instância do Moodle está configurada de acordo com as melhores práticas. Nesta página, você encontra recomendações e verificações para a operação ideal do Boost Union. Se você achar que uma recomendação específica não se aplica à sua instância, poderá silenciá-la.';
$string['recommendationopensetting'] = 'Abrir configuração';
$string['recommendationmoreinfo'] = 'Mais informações';
$string['recommendationviewall'] = 'Ver todas as recomendações';
$string['recommendationautofix'] = 'Corrigir recomendação automaticamente';
$string['recommendationautofixsuccess'] = 'A recomendação foi corrigida automaticamente.';
$string['recommendationstatusheader'] = 'Status';
$string['recommendationrecommendationheader'] = 'Recomendação';
$string['recommendationsummaryheader'] = 'Resumo';
$string['recommendationactionsheader'] = 'Ações';
$string['recommendationcategory_moodlecore'] = 'Núcleo do Moodle (Core)';
$string['recommendationcategory_boostunion'] = 'Boost Union';
$string['recommendationcategory_thirdparty'] = 'Plugins de terceiros';
$string['recommendationcategory_usability'] = 'Usabilidade';
$string['recommendationcategory_accessibility'] = 'Acessibilidade';
$string['recommendationcategory_mwp'] = 'Moodle Workplace™';
$string['recommendationstatus_ok'] = 'OK';
$string['recommendationstatus_ok_description'] = 'Com esta recomendação, tudo está em perfeitas condições. Nenhuma ação é necessária.';
$string['recommendationstatus_check'] = 'Verificar';
$string['recommendationstatus_check_description'] = 'Esta recomendação solicita uma verificação manual, pois o Boost Union não pode avaliar automaticamente se realmente há um problema.';
$string['recommendationstatus_notice'] = 'Aviso';
$string['recommendationstatus_notice_description'] = 'Esta recomendação serve para chamar sua atenção, mas não há necessidade imediata de ação.';
$string['recommendationstatus_warning'] = 'Alerta';
$string['recommendationstatus_warning_description'] = 'Esta recomendação precisa da sua atenção. As verificações internas indicaram que algo está configurado incorretamente e pode não funcionar como esperado.';
$string['recommendationstatus_na'] = 'N/D';
$string['recommendationstatus_na_description'] = 'Esta recomendação não é aplicável à sua configuração atual ou não há dados suficientes para uma avaliação final.';
$string['recommendationstatus_muted'] = 'Silenciada';
$string['recommendationstatus_muted_description'] = 'Esta recomendação está atualmente silenciada. Ela não incomodará você, a menos que você a ative novamente.';
$string['recommendationmute'] = 'Silenciar recomendação';
$string['recommendationunmute'] = 'Reativar recomendação';
$string['recommendationmutesuccess'] = 'A recomendação foi silenciada.<br />Você não será mais incomodado por ela a partir de agora, mas poderá reativá-la a qualquer momento.';
$string['recommendationunmutesuccess'] = 'A recomendação foi reativada.';
$string['recommendationsattentionalert'] = 'Algumas recomendações do Boost Union precisam da sua atenção. Por favor, revise a página de <a href="{$a->url}">Recomendações</a>.';
$string['recommendationsnotificationtitle'] = 'Recomendação do Boost Union';
$string['recommendationcurrentstatus'] = 'Status atual';
$string['recommendationpossiblesolutions'] = 'Possíveis soluções';
$string['recommendationsolution_both'] = 'Você pode clicar no ícone de varinha mágica para que o Boost Union corrija automaticamente esta recomendação ou clicar no ícone de engrenagem para verificar as configurações afetadas manualmente.';
$string['recommendationsolution_autofixonly'] = 'Você pode clicar no ícone de varinha mágica para que o Boost Union corrija automaticamente esta recomendação.';
$string['recommendationsolution_actionurlonly'] = 'Você pode clicar no ícone de engrenagem para verificar as configurações afetadas, mas infelizmente o Boost Union não pode corrigir esta recomendação automaticamente.';
$string['recommendationsolution_check'] = 'Por favor, revise as configurações afetadas de acordo com o resumo da recomendação. Se você considerar que se trata de um falso positivo, poderá silenciar esta recomendação.';

// Recommendation: Slash arguments support.
$string['recommendation_slasharguments_title'] = 'Suporte a argumentos de barra (Slash arguments)';
$string['recommendation_slasharguments_summary'] = 'Os argumentos de barra (slash arguments) devem estar ativados para que todos os recursos do Boost Union funcionem corretamente.';
$string['recommendation_slasharguments_description'] = 'Alguns recursos do Boost Union dependem da função slasharguments do núcleo do Moodle para funcionar corretamente. Se os argumentos de barra estiverem desativados, alguns recursos do Boost Union não funcionarão como esperado, por exemplo, várias opções de marca de flavours. Ative os argumentos de barra em sua instância do Moodle.';

// Recommendation: Theme Boost preset.
$string['recommendation_themeboostpreset_title'] = 'Predefinição do tema Boost (Preset)';
$string['recommendation_themeboostpreset_summary'] = 'A predefinição do Boost deve ser definida como default.scss para uma apresentação ideal do Boost Union.';
$string['recommendation_themeboostpreset_description'] = 'O Boost Union é implementado e testado sobre a predefinição default.scss do Boost, que é o padrão nas instalações do Moodle. Você pode configurar uma predefinição diferente, mas deve estar ciente de que a apresentação visual do Boost Union pode ser afetada.';

// Recommendation: Moodle core brand assets.
$string['recommendation_corebrandasset_title'] = 'Upload de {$a}';
$string['recommendation_corebrandasset_summary'] = 'Um {$a} não deve ser enviado nas configurações do núcleo do Moodle, pois o Boost Union usa sua própria configuração de {$a}.';
$string['recommendation_corebrandasset_description'] = 'O Boost Union usa sua própria configuração de {$a} e não utiliza a configuração de {$a} do núcleo do Moodle. A menos que outro tema também seja usado neste site onde este {$a} será apresentado, um {$a} enviado no núcleo do Moodle provavelmente nunca será usado e deve ser excluído.';

// Recommendation: Moodle core auth instructions.
$string['recommendation_coreauthinstructions_title'] = 'Instruções de autenticação';
$string['recommendation_coreauthinstructions_summary'] = 'As instruções de autenticação do núcleo do Moodle devem estar vazias, pois o Boost Union usa suas próprias instruções de login.';
$string['recommendation_coreauthinstructions_description'] = 'O Boost Union não renderiza a configuração auth_instructions do núcleo do Moodle na página de login. Se o Boost Union for usado como o tema para usuários não conectados, esses usuários não verão essas instruções e, portanto, elas devem ser limpas.';

// Recommendation: Infobanner on Login page with side-by-side login arrangement.
$string['recommendation_infobannerloginpagesidebyside_title'] = 'Banner informativo na página de login';
$string['recommendation_infobannerloginpagesidebyside_summary'] = 'Os banners de informação na página de login com disposição lado a lado devem ser o mais concisos possível.';
$string['recommendation_infobannerloginpagesidebyside_details'] = 'Na disposição de página de login lado a lado, os banners informativos são exibidos apenas na coluna direita sobre o formulário de login. Isso significa que a largura disponível é reduzida. Mantenha o conteúdo desses banners o mais curto e conciso possível para evitar sobrecarregar a página de login.';

// Recommendation: Footnote on Login page with side-by-side login arrangement.
$string['recommendation_footnoteloginpagesidebyside_title'] = 'Nota de rodapé na página de login';
$string['recommendation_footnoteloginpagesidebyside_summary'] = 'A nota de rodapé na página de login com disposição lado a lado deve funcionar também no painel direito.';
$string['recommendation_footnoteloginpagesidebyside_details'] = 'Na disposição de página de login lado a lado, a nota de rodapé é exibida na coluna direita dentro do formulário de login, não abaixo de todo o conteúdo da página. Atente-se a essa diferença e certifique-se de que o conteúdo fique legível. Se o conteúdo for muito grande, desative a nota de rodapé no layout de login e defina instruções de login mais curtas.';

// Recommendation: Boost Union MWP extension.
$string['recommendation_mwpextension_title'] = 'Extensão Boost Union MWP';
$string['recommendation_mwpextension_summary'] = 'A extensão Boost Union MWP deve ser instalada ao executar no Moodle Workplace™.';
$string['recommendation_mwpextension_description'] = 'O Boost Union detectou que esta instância do Moodle está executando o Moodle Workplace™, pois o plugin tool_tenant está instalado. No entanto, a extensão Boost Union MWP não está instalada. Sem esta extensão, o Boost Union não terá suporte a tenants e widgets essenciais do Moodle Workplace™.<br /><br />Existe a edição Boost Union MWP que oferece suporte total ao Moodle Workplace™ e é mantida pelo co-mantenedor bdecent. Saiba mais na <a href="https://bdecent.de/union" target="_blank">página do produto bdecent</a>.';

// Recommendation: Companion plugin tool_imagepicker.
$string['recommendation_toolimagepicker_title'] = 'Plugin complementar tool_imagepicker';
$string['recommendation_toolimagepicker_summary'] = 'O plugin complementar tool_imagepicker deve ser instalado para permitir que os usuários recortem as imagens que enviam para os recursos do Boost Union.';
$string['recommendation_toolimagepicker_description'] = 'O Boost Union pode usar o elemento de formulário seletor de imagens do plugin complementar tool_imagepicker nos campos de envio de imagem voltados aos usuários finais, por enquanto a imagem do cabeçalho do curso nas configurações do curso. Esse elemento amplia o gerenciador de arquivos do Moodle com um recortador de imagens, que permite ao usuário recortar a imagem enviada diretamente no Moodle antes de ela ser usada.<br /><br />Se o tool_imagepicker não estiver instalado neste site, o Boost Union usará o gerenciador de arquivos padrão do Moodle nesses campos. Isso funciona bem, mas os usuários não poderão recortar as imagens. Portanto, se você quiser oferecer o recorte de imagens aos usuários, certifique-se de que o tool_imagepicker esteja instalado.';
$string['privacy:flavourspurgesessioncache'] = 'O flavour em cache que se aplica ao usuário será determinado novamente no próximo carregamento de página, pois o usuário foi adicionado a ou removido de um coorte usado por um flavour.';
$string['privacy:infobannerdismissed'] = 'O usuário dispensou o banner informativo {$a}.';
$string['privacy:menupurgesessioncache'] = 'Os menus inteligentes em cache do usuário serão montados novamente no próximo carregamento de página, pois os papéis, as conclusões de curso, o perfil ou o idioma da sessão do usuário mudaram.';
$string['privacy:metadata:preference:flavourspurgesessioncache'] = 'Um indicador para limpar o cache de flavours do usuário no próximo carregamento de página depois que o usuário foi adicionado a ou removido de um coorte usado por um flavour.';
$string['privacy:metadata:preference:infobannerdismissed'] = 'A preferência do usuário de ocultar um banner informativo dispensável depois que ele o dispensou.';
$string['privacy:metadata:preference:menupurgesessioncache'] = 'Um indicador para limpar o cache de menus inteligentes do usuário no próximo carregamento de página depois que os papéis, as conclusões de curso, o perfil ou o idioma da sessão do usuário mudaram.';

// Privacy API.

// Capabilities.
$string['boost_union:configure'] = 'Configurar o tema como não-administrador';
$string['boost_union:viewhintcourseguestenrol'] = 'Visualizar aviso de inscrição de convidados em cursos visíveis.';
$string['boost_union:viewhintcourseselfenrol'] = 'Visualizar aviso de autoinscrição irrestrita em cursos visíveis.';
$string['boost_union:viewhintinhiddencourse'] = 'Visualizar aviso em cursos ocultos.';
$string['boost_union:viewregionheader'] = 'Visualizar a região de blocos Cabeçalho';
$string['boost_union:editregionheader'] = 'Editar a região de blocos Cabeçalho';
$string['boost_union:viewregionoutsideleft'] = 'Visualizar a região de blocos Externo (esquerda)';
$string['boost_union:editregionoutsideleft'] = 'Editar a região de blocos Externo (esquerda)';
$string['boost_union:viewregionoutsideright'] = 'Visualizar a região de blocos Externo (direita)';
$string['boost_union:editregionoutsideright'] = 'Editar a região de blocos Externo (direita)';
$string['boost_union:viewregionoutsidetop'] = 'Visualizar a região de blocos Externo (topo)';
$string['boost_union:editregionoutsidetop'] = 'Editar a região de blocos Externo (topo)';
$string['boost_union:viewregionoutsidebottom'] = 'Visualizar a região de blocos Externo (base)';
$string['boost_union:editregionoutsidebottom'] = 'Editar a região de blocos Externo (base)';
$string['boost_union:viewregioncontentupper'] = 'Visualizar a região de blocos Conteúdo (superior)';
$string['boost_union:editregioncontentupper'] = 'Editar a região de blocos Conteúdo (superior)';
$string['boost_union:viewregioncontentlower'] = 'Visualizar a região de blocos Conteúdo (inferior)';
$string['boost_union:editregioncontentlower'] = 'Editar a região de blocos Conteúdo (inferior)';
$string['boost_union:viewregionfooterleft'] = 'Visualizar a região de blocos Rodapé (esquerda)';
$string['boost_union:editregionfooterleft'] = 'Editar a região de blocos Rodapé (esquerda)';
$string['boost_union:viewregionfooterright'] = 'Visualizar a região de blocos Rodapé (direita)';
$string['boost_union:editregionfooterright'] = 'Editar a região de blocos Rodapé (direita)';
$string['boost_union:viewregionfootercenter'] = 'Visualizar a região de blocos Rodapé (centro)';
$string['boost_union:editregionfootercenter'] = 'Editar a região de blocos Rodapé (centro)';
$string['boost_union:viewregionoffcanvasleft'] = 'Visualizar a região de blocos Off-canvas (esquerda)';
$string['boost_union:editregionoffcanvasleft'] = 'Editar a região de blocos Off-canvas (esquerda)';
$string['boost_union:viewregionoffcanvasright'] = 'Visualizar a região de blocos Off-canvas (direita)';
$string['boost_union:editregionoffcanvasright'] = 'Editar a região de blocos Off-canvas (direita)';
$string['boost_union:viewregionoffcanvascenter'] = 'Visualizar a região de blocos Off-canvas (centro)';
$string['boost_union:editregionoffcanvascenter'] = 'Editar a região de blocos Off-canvas (centro)';
$string['boost_union:overridecourseheaderincourse'] = 'Sobrepor as configurações de cabeçalho em um curso';
$string['boost_union:transfercourseheaderduringimport'] = 'Transferir configurações de cabeçalho do curso durante a importação';
$string['boost_union:overridesectionincourse'] = 'Sobrepor as configurações de seção em um curso';

// Caches.
$string['cachedef_flavours'] = 'Flavours aplicáveis ao ID da categoria da página para o usuário atual';
$string['cachedef_smartmenus'] = 'Menus inteligentes';
$string['cachedef_smartmenu_items'] = 'Itens de menus inteligentes';
$string['cachedef_touchiconsios'] = 'Arquivos de ícone de toque para iOS';
$string['cachedef_hooksuppress'] = 'Supressões de hook';
$string['cachedef_fontawesomeicons'] = 'Mapa de ícones FontAwesome';
$string['cachedef_courseoverrides'] = 'Sobreposições de configurações específicas de curso';

// Scheduled tasks.
$string['task_purgecache'] = 'Purgar cache do tema';

// Checks API: Recommendations.
$string['checkrecommendations'] = 'Recomendações do Boost Union';
$string['checkrecommendationsinfo'] = 'Pelo menos uma recomendação do Boost Union precisa de atenção. No entanto, como o Boost Union não é o tema ativo deste site, isto é informado apenas como informação.';
$string['checkrecommendationsok'] = 'Nenhuma recomendação do Boost Union precisa de atenção no momento.';
$string['checkrecommendationswarning'] = 'Pelo menos uma recomendação do Boost Union precisa de atenção.';
$string['checkrecommendationsdetails'] = 'Revise as recomendações na página de <a href="{$a->url}">Recomendações</a>.';

// Upgrade notices.
$string['upgradenotice_2022080922'] = 'A partir desta versão, o Boost Union possui suas próprias configurações de logotipo e logotipo compacto e não usa mais esses arquivos das configurações do núcleo do Moodle.';
$string['upgradenotice_2022080922_logo'] = 'logotipo';
$string['upgradenotice_2022080922_logocompact'] = 'logotipo compacto';
$string['upgradenotice_2022080922_copied'] = 'O arquivo existente de <strong>{$a}</strong> das configurações do núcleo do Moodle foi copiado para a configuração de {$a} do Boost Union durante esta atualização. Por favor, verifique o resultado.';
$string['upgradenotice_2022080922_notcopied'] = 'A configuração de <strong>{$a}</strong> no Boost Union está vazia agora. Se desejar usar um {$a} no Boost Union a partir de agora, basta enviá-lo nas configurações de {$a} do Boost Union mais tarde.';
$string['upgradenotice_2025041410'] = 'A configuração "Exibir aviso para acesso de visitantes" foi atualizada para suportar mais opções. Sua configuração existente (que estava definida como "Sim") foi migrada para a nova opção "Sim, mas apenas se nenhuma senha de visitante estiver definida".';
$string['upgradenotice_2025041413'] = 'A configuração "courselistinghowfields" foi renomeada para "courselistingshowfields" para corrigir um erro de digitação. Sua configuração existente foi migrada para o novo nome da configuração.';
$string['upgradenotice_2025041416'] = 'Os divisores de menu inteligente agora estão disponíveis como um tipo dedicado de item de menu. Os divisores existentes (criados usando o tipo cabeçalho com cerquilhas #) foram convertidos automaticamente para o novo tipo de divisor.';
$string['upgradenotice_2025100623'] = 'As opções de cor da barra de navegação "Barra de navegação na cor primária com fonte escura" e "Barra de navegação na cor primária com fonte clara" foram renomeadas para "Barra de navegação colorida com fonte escura" e "Barra de navegação colorida com fonte clara". Sua configuração existente foi migrada automaticamente. Além disso, a cor primária da sua marca foi transferida para a nova configuração "Tonalidade da barra de navegação" para manter a aparência visual anterior.';
