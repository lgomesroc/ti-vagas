# Estrutura do Projeto

Árvore gerada a partir dos caminhos versionados pelo Git. A listagem é recursiva e segue a mesma regra em todas as pastas:

1. Diretórios primeiro, em ordem alfabética;
2. Arquivos depois, em ordem alfabética.

A comparação alfabética não diferencia maiúsculas de minúsculas. A árvore não inclui dependências instaladas, caches, arquivos temporários ou conteúdo ignorado pelo Git.

- Branch de referência: `refactor/vacancy-sources-modular`
- Commit-base da branch: `2d47f2d0dd97b534314a6df3b789425ce8540a66`
- Diretórios versionados na árvore desta branch: **68**
- Arquivos versionados na árvore desta branch: **505**

## Inclusões e exclusões desde a estrutura documentada anteriormente

Comparação entre o snapshot anterior (`7b8ed01b5e5af50865491bab1d5436b6f129daa2`) e a versão de `main` usada como base desta branch (`2d47f2d0dd97b534314a6df3b789425ce8540a66`).

### Pastas

- Incluídas: nenhuma.
- Excluídas: nenhuma.

### Arquivos incluídos (18)

- `app/Sources/BambooHrGlobalSource.php`
- `app/Sources/BreezyHrGlobalSource.php`
- `app/Sources/EmpregosComBrSource.php`
- `app/Sources/InfoJobsSource.php`
- `app/Sources/PersonioGlobalSource.php`
- `app/Sources/RipplingGlobalSource.php`
- `app/Sources/SeniorHcmSource.php`
- `app/Sources/TrakstarHireGlobalSource.php`
- `LICENSE`
- `tests/Feature/BambooHrGlobalSourceTest.php`
- `tests/Feature/BreezyHrGlobalSourceTest.php`
- `tests/Feature/EmpregosComBrSourceTest.php`
- `tests/Feature/InfoJobsSourceTest.php`
- `tests/Feature/InhireGlobalSourceTest.php`
- `tests/Feature/PersonioGlobalSourceTest.php`
- `tests/Feature/RipplingGlobalSourceTest.php`
- `tests/Feature/SeniorHcmSourceTest.php`
- `tests/Feature/TrakstarHireGlobalSourceTest.php`

### Arquivos excluídos (3)

- `.github/workflows/linkedin-session-monitor.yml`
- `.github/workflows/run-neon-migrations-once.yml`
- `.github/workflows/run-production-migrations.yml`

## Alterações introduzidas nesta branch

- Nova pasta: `config/vacancy_sources/`.
- 57 fragmentos PHP, um para cada chave de primeiro nível de `config/vacancy_sources.php`.
- Novo `config/vacancy_sources/README.md`, explicando que os fragmentos são preparatórios e ainda não são carregados pela aplicação.
- Novo teste `tests/Unit/VacancySourceConfigFragmentsTest.php`, que compara os fragmentos com o arquivo original.
- Este documento foi atualizado para refletir a árvore real e registrar inclusões/exclusões.
- Arquivos excluídos nesta branch: **nenhum**.
- Pastas excluídas nesta branch: **nenhuma**.
- O arquivo original `config/vacancy_sources.php` permanece intacto e continua sendo a configuração efetivamente utilizada pelo projeto. Nenhuma alteração foi feita na fábrica de fontes ou no carregamento da configuração.

## Árvore atual

```text
├── .github/
│
 
 
 
└
─
─
 
w
o
r
k
f
l
o
w
s
/


│


 


 


 


 


 


 


 


├


─


─


 


a


b


l


e


r


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


c


i


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


c


o


p


y


-


p


r


i


s


m


a


-


t


o


-


n


e


o


n


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


g


u


p


y


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


i


m


p


o


r


t


-


e


y


-


p


r


o


d


u


c


t


i


o


n


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


i


n


h


i


r


e


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


l


i


n


k


e


d


i


n


-


j


o


b


s


-


b


a


s


i


s


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


l


i


n


k


e


d


i


n


-


j


o


b


s


-


b


r


q


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


l


i


n


k


e


d


i


n


-


j


o


b


s


-


c


a


s


t


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


l


i


n


k


e


d


i


n


-


j


o


b


s


-


g


f


t


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


l


i


n


k


e


d


i


n


-


j


o


b


s


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


l


i


n


k


e


d


i


n


-


p


o


s


t


s


-


c


i


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


l


i


n


k


e


d


i


n


-


p


o


s


t


s


.


y


m


l






│


 


 


 


 


 


 


 


├


─


─


 


l


i


n


k


e


d


i


n


-


s


e


c


o


n


d


a


r


y


-


s


e


a


r


c


h


.


y


m


l






│


 


 


 


 


 


 


 


└


─


─


 


v


a


c


a


n


c


i


e


s


.


y


m


l
├── app/
│
 
 
 
├
─
─
 
C
o
n
s
o
l
e
/


│


 


 


 


│


 


 


 


└


─


─


 


C


o


m


m


a


n


d


s


/






│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






h






e






c






k






N






e






t






w






o






r






k






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






h






e






c






k






V






a






c






a






n






c






y






L






i






n






k






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






o






l






l






e






c






t






G






u






p






y






C






o






m






p






a






n






y






V






a






c






a






n






c






i






e






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






o






l






l






e






c






t






G






u






p






y






V






a






c






a






n






c






i






e






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






o






l






l






e






c






t






I






n






h






i






r






e






V






a






c






a






n






c






i






e






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






o






l






l






e






c






t






L






i






n






k






e






d






I






n






J






o






b






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






o






l






l






e






c






t






L






i






n






k






e






d






I






n






P






o






s






t






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






o






l






l






e






c






t






L






i






n






k






e






d






I






n






S






e






c






o






n






d






a






r






y






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






o






l






l






e






c






t






S






i






n






g






l






e






V






a






c






a






n






c






y






S






o






u






r






c






e






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






o






l






l






e






c






t






V






a






c






a






n






c






i






e






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






D






i






a






g






n






o






s






e






L






i






n






k






e






d






I






n






S






e






a






r






c






h






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






G






e






n






e






r






a






t






e






V






a






p






i






d






K






e






y






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






I






m






p






o






r






t






I






b






g






e






G






e






o






g






r






a






p






h






y






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






P






r






u






n






e






E






x






p






i






r






e






d






V






a






c






a






n






c






i






e






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






R






e






s






o






l






v






e






V






a






c






a






n






c






y






M






u






n






i






c






i






p






a






l






i






t






i






e






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






R






e






v






i






e






w






L






i






n






k






e






d






I






n






P






o






s






t






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






S






e






n






d






P






u






s






h






N






o






t






i






f






i






c






a






t






i






o






n






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






U






p






d






a






t






e






L






i






n






k






e






d






I






n






P






o






s






t






C






a






n






d






i






d






a






t






e






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






U






p






d






a






t






e






N






e






t






w






o






r






k






L






i






s






t






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






└






─






─






 






V






a






c






a






n






c






y






Q






u






e






u






e






S






i






z






e






.






p






h






p


│
 
 
 
├
─
─
 
C
o
n
t
r
a
c
t
s
/


│


 


 


 


│


 


 


 


├


─


─


 


N


e


t


w


o


r


k


D


e


t


e


c


t


o


r


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


V


a


c


a


n


c


y


S


o


u


r


c


e


.


p


h


p


│
 
 
 
├
─
─
 
E
x
c
e
p
t
i
o
n
s
/


│


 


 


 


│


 


 


 


└


─


─


 


S


o


u


r


c


e


R


a


t


e


L


i


m


i


t


e


d


E


x


c


e


p


t


i


o


n


.


p


h


p


│
 
 
 
├
─
─
 
H
t
t
p
/


│


 


 


 


│


 


 


 


├


─


─


 


C


o


n


t


r


o


l


l


e


r


s


/






│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






C






o






n






t






r






o






l






l






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






L






o






c






a






t






i






o






n






R






e






f






r






e






s






h






C






o






n






t






r






o






l






l






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






P






u






s






h






S






u






b






s






c






r






i






p






t






i






o






n






C






o






n






t






r






o






l






l






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






V






a






c






a






n






c






y






C






o






n






t






r






o






l






l






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






W






e






l






c






o






m






e






C






o






n






t






r






o






l






l






e






r






.






p






h






p






│


 


 


 


│


 


 


 


└


─


─


 


M


i


d


d


l


e


w


a


r


e


/






│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






C






a






p






t






u






r






e






U






t






m






P






a






r






a






m






e






t






e






r






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






E






n






s






u






r






e






W






e






l






c






o






m






e






A






c






c






e






p






t






e






d






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






E






v






a






l






u






a






t






e






N






e






t






w






o






r






k






R






e






p






u






t






a






t






i






o






n






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






├






─






─






 






F






o






r






c






e






H






t






t






p






s






.






p






h






p














│






 






 






 






│






 






 






 






 






 






 






 






└






─






─






 






R






e






j






e






c






t






L






o






c






a






t






i






o






n






O






v






e






r






r






i






d






e






s






.






p






h






p


│
 
 
 
├
─
─
 
J
o
b
s
/


│


 


 


 


│


 


 


 


├


─


─


 


F


e


t


c


h


L


i


n


k


e


d


I


n


J


o


b


s


J


o


b


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


F


e


t


c


h


V


a


c


a


n


c


y


S


o


u


r


c


e


J


o


b


.


p


h


p


│
 
 
 
├
─
─
 
M
o
d
e
l
s
/


│


 


 


 


│


 


 


 


├


─


─


 


J


o


b


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


J


o


b


S


c


a


n


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


P


o


s


t


C


a


n


d


i


d


a


t


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


M


u


n


i


c


i


p


a


l


i


t


y


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


u


s


h


S


u


b


s


c


r


i


p


t


i


o


n


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


U


s


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


V


a


c


a


n


c


y


A


v


a


i


l


a


b


i


l


i


t


y


C


h


e


c


k


.


p


h


p


│
 
 
 
├
─
─
 
P
r
o
v
i
d
e
r
s
/


│


 


 


 


│


 


 


 


└


─


─


 


A


p


p


S


e


r


v


i


c


e


P


r


o


v


i


d


e


r


.


p


h


p


│
 
 
 
├
─
─
 
S
e
r
v
i
c
e
s
/


│


 


 


 


│


 


 


 


├


─


─


 


G


e


o


/






│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






S






e






c






u






r






i






t






y






/














│














 














 














 














│














 














 














 














│














 














 














 














│














 














 














 














├














─














─














 














L














o














c














a














t














i














o














n














A














s














s














e














s














s














m














e














n














t














.














p














h














p






























│














 














 














 














│














 














 














 














│














 














 














 














│














 














 














 














├














─














─














 














L














o














c














a














t














i














o














n














G














u














a














r














d














.














p














h














p






























│














 














 














 














│














 














 














 














│














 














 














 














│














 














 














 














├














─














─














 














L














o














c














a














t














i














o














n














P














r














o














o














f














.














p














h














p






























│














 














 














 














│














 














 














 














│














 














 














 














│














 














 














 














├














─














─














 














L














o














c














a














t














i














o














n














S














a














m














p














l














e














.














p














h














p






























│














 














 














 














│














 














 














 














│














 














 














 














│














 














 














 














└














─














─














 














L














o














c














a














t














i














o














n














S














p














o














o














f














i














n














g














D














e














t














e














c














t














o














r














.














p














h














p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






I






b






g






e






G






e






o






g






r






a






p






h






y






I






m






p






o






r






t






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






I






p






L






o






c






a






t






i






o






n






R






e






s






o






l






v






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






M






u






n






i






c






i






p






a






l






i






t






y






D






i






r






e






c






t






o






r






y






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






R






e






g






i






o






n






S






c






o






p






e






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






V






a






c






a






n






c






y






L






o






c






a






t






i






o






n






R






e






s






o






l






v






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






V






i






s






i






t






o






r






L






o






c






a






t






i






o






n






R






e






s






o






l






v






e






r






.






p






h






p






│


 


 


 


│


 


 


 


├


─


─


 


N


e


t


w


o


r


k


/






│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






D






e






t






e






c






t






o






r






s






/














│














 














 














 














│














 














 














 














│














 














 














 














│














 














 














 














├














─














─














 














A














b














u














s














e














I














p














D














b














D














e














t














e














c














t














o














r














.














p














h














p






























│














 














 














 














│














 














 














 














│














 














 














 














│














 














 














 














└














─














─














 














L














i














s














t














D














e














t














e














c














t














o














r














.














p














h














p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






A






b






u






s






e






T






r






a






c






k






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






I






p






F






i






n






g






e






r






p






r






i






n






t






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






I






p






L






i






s






t






S






t






o






r






e






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






I






p






R






a






n






g






e






S






e






t






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






L






i






s






t






P






a






r






s






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






N






e






t






w






o






r






k






A






c






t






i






o






n






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






N






e






t






w






o






r






k






A






s






s






e






s






s






m






e






n






t






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






N






e






t






w






o






r






k






C






a






t






e






g






o






r






y






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






N






e






t






w






o






r






k






C






l






a






s






s






i






f






i






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






N






e






t






w






o






r






k






P






o






l






i






c






y






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






N






e






t






w






o






r






k






S






i






g






n






a






l






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






S






i






g






n






a






l






C






o






n






f






i






d






e






n






c






e






.






p






h






p






│


 


 


 


│


 


 


 


├


─


─


 


P


u


s


h


/






│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






B






a






s






e






6






4






U






r






l






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






E






c






K






e






y






s






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






N






e






w






V






a






c






a






n






c






y






N






o






t






i






f






i






e






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






P






a






y






l






o






a






d






E






n






c






r






y






p






t






o






r






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






P






u






s






h






E






n






d






p






o






i






n






t






P






o






l






i






c






y






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






P






u






s






h






R






e






s






u






l






t






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






V






a






p






i






d






.






p






h






p














│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






W






e






b






P






u






s






h






C






l






i






e






n






t






.






p






h






p






│


 


 


 


│


 


 


 


├


─


─


 


G


e


o


L


o


c


a


t


i


o


n


N


o


r


m


a


l


i


z


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


P


o


s


t


A


u


t


o


P


u


b


l


i


s


h


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


P


o


s


t


C


a


n


d


i


d


a


t


e


P


r


o


c


e


s


s


o


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


P


o


s


t


S


e


a


r


c


h


C


l


i


e


n


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


P


u


b


l


i


c


P


o


s


t


F


e


t


c


h


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


U


r


l


I


n


s


p


e


c


t


o


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


A


v


a


i


l


a


b


i


l


i


t


y


D


e


t


e


c


t


o


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


D


u


p


l


i


c


a


t


e


D


e


t


e


c


t


o


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


E


d


i


t


o


r


i


a


l


F


i


l


t


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


I


m


p


o


r


t


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


L


i


n


k


C


h


e


c


k


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


L


i


s


t


i


n


g


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


L


o


c


a


t


i


o


n


F


i


l


t


e


r


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


V


a


c


a


n


c


y


S


o


u


r


c


e


F


a


c


t


o


r


y


.


p


h


p


│
 
 
 
├
─
─
 
S
o
u
r
c
e
s
/


│


 


 


 


│


 


 


 


├


─


─


 


A


b


l


e


r


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


A


s


h


b


y


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


a


m


b


o


o


H


r


G


l


o


b


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


i


z


n


e


o


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


n


e


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


r


a


d


e


s


c


o


C


s


o


d


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


r


e


e


z


y


H


r


G


l


o


b


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


t


g


P


a


c


t


u


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


C


o


m


p


l


e


o


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


C


w


i


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


D


e


r


e


v


o


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


D


i


g


i


t


r


o


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


E


i


g


h


t


f


o


l


d


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


E


m


p


r


e


g


o


s


C


o


m


B


r


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


F


a


c


t


o


r


i


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


e


e


k


H


u


n


t


e


r


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


o


o


g


l


e


C


a


r


e


e


r


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


r


e


e


n


h


o


u


s


e


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


u


p


y


C


o


m


p


a


n


y


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


u


p


y


G


l


o


b


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


u


p


y


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


b


m


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


n


f


o


J


o


b


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


n


h


i


r


e


G


l


o


b


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


n


h


i


r


e


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


J


o


b


C


o


n


v


o


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


J


o


b


y


l


o


n


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


J


o


u


r


n


y


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


e


v


e


r


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


e


v


t


y


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


J


o


b


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


M


i


c


r


o


s


o


f


t


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


M


i


n


d


s


i


g


h


t


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


N


e


r


d


i


n


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


N


e


t


V


a


g


a


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


N


o


r


t


J


o


b


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


O


r


a


c


l


e


H


c


m


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


O


w


n


C


a


r


e


e


r


P


a


g


e


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


O


z


y


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


a


n


d


a


p


e


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


e


r


s


o


n


i


o


G


l


o


b


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


l


o


o


r


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


r


o


g


r


a


m


a


t


h


o


r


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


Q


u


i


c


k


i


n


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


a


d


a


n


c


y


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


a


d


a


r


T


e


c


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


e


c


r


u


t


A


i


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


i


o


V


a


g


a


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


i


p


p


l


i


n


g


G


l


o


b


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


j


E


m


p


r


e


g


o


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


e


n


i


o


r


H


c


m


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


e


n


s


e


d


i


a


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


m


a


r


t


R


e


c


r


u


i


t


e


r


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


o


l


i


d


e


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


u


c


c


e


s


s


F


a


c


t


o


r


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


T


a


l


e


n


t


b


r


a


n


d


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


T


e


a


m


t


a


i


l


o


r


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


T


o


t


v


s


A


t


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


T


r


a


k


s


t


a


r


H


i


r


e


G


l


o


b


a


l


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


g


a


s


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


W


o


r


k


a


b


l


e


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


W


o


r


k


d


a


y


S


o


u


r


c


e


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


Z


o


h


o


R


e


c


r


u


i


t


S


o


u


r


c


e


.


p


h


p


│
 
 
 
└
─
─
 
S
u
p
p
o
r
t
/


│


 


 


 


 


 


 


 


└


─


─


 


O


u


t


b


o


u


n


d


L


i


n


k


.


p


h


p
├── bootstrap/
│
 
 
 
├
─
─
 
c
a
c
h
e
/


│


 


 


 


│


 


 


 


└


─


─


 


.


g


i


t


i


g


n


o


r


e


│
 
 
 
├
─
─
 
a
p
p
.
p
h
p


│
 
 
 
└
─
─
 
p
r
o
v
i
d
e
r
s
.
p
h
p
├── config/
│
 
 
 
├
─
─
 
v
a
c
a
n
c
y
_
s
o
u
r
c
e
s
/


│


 


 


 


│


 


 


 


├


─


─


 


a


b


l


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


a


s


h


b


y


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


b


a


m


b


o


o


h


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


b


i


z


n


e


o


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


b


n


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


b


r


a


d


e


s


c


o


_


c


s


o


d


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


b


r


e


e


z


y


_


h


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


c


o


m


p


l


e


o


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


c


w


i


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


d


e


r


e


v


o


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


d


i


g


i


t


r


o


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


e


i


g


h


t


f


o


l


d


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


e


m


p


r


e


g


o


s


_


c


o


m


_


b


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


f


a


c


t


o


r


i


a


l


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


g


e


e


k


h


u


n


t


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


g


o


o


g


l


e


_


c


a


r


e


e


r


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


g


r


e


e


n


h


o


u


s


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


g


u


p


y


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


i


b


m


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


i


n


f


o


j


o


b


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


i


n


h


i


r


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


j


o


b


c


o


n


v


o


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


j


o


b


y


l


o


n


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


j


o


u


r


n


y


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


l


e


v


e


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


l


e


v


t


y


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


m


i


c


r


o


s


o


f


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


m


i


n


d


s


i


g


h


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


n


e


r


d


i


n


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


n


e


t


v


a


g


a


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


o


r


a


c


l


e


_


h


c


m


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


o


w


n


_


c


a


r


e


e


r


_


p


a


g


e


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


o


z


y


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


p


a


n


d


a


p


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


p


e


r


s


o


n


i


o


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


p


l


o


o


r


a


l


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


p


r


o


g


r


a


m


a


t


h


o


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


q


u


i


c


k


i


n


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


r


a


d


a


n


c


y


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


r


a


d


a


r


t


e


c


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


E


A


D


M


E


.


m


d






│


 


 


 


│


 


 


 


├


─


─


 


r


e


c


r


u


t


a


i


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


r


i


o


v


a


g


a


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


r


i


p


p


l


i


n


g


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


r


j


e


m


p


r


e


g


o


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


s


e


n


i


o


r


_


h


c


m


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


s


e


n


s


e


d


i


a


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


s


m


a


r


t


r


e


c


r


u


i


t


e


r


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


s


o


l


i


d


e


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


s


u


c


c


e


s


s


f


a


c


t


o


r


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


t


a


l


e


n


t


b


r


a


n


d


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


t


e


a


m


t


a


i


l


o


r


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


t


o


t


v


s


_


a


t


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


t


r


a


k


s


t


a


r


_


h


i


r


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


v


a


g


a


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


w


o


r


k


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


w


o


r


k


d


a


y


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


z


o


h


o


_


r


e


c


r


u


i


t


.


p


h


p


│
 
 
 
├
─
─
 
a
p
p
.
p
h
p


│
 
 
 
├
─
─
 
a
u
t
h
.
p
h
p


│
 
 
 
├
─
─
 
c
a
c
h
e
.
p
h
p


│
 
 
 
├
─
─
 
d
a
t
a
b
a
s
e
.
p
h
p


│
 
 
 
├
─
─
 
f
i
l
e
s
y
s
t
e
m
s
.
p
h
p


│
 
 
 
├
─
─
 
g
e
o
_
r
e
g
i
o
n
s
.
p
h
p


│
 
 
 
├
─
─
 
l
i
n
k
e
d
i
n
.
p
h
p


│
 
 
 
├
─
─
 
l
o
c
a
t
i
o
n
_
g
u
a
r
d
.
p
h
p


│
 
 
 
├
─
─
 
l
o
g
g
i
n
g
.
p
h
p


│
 
 
 
├
─
─
 
m
a
i
l
.
p
h
p


│
 
 
 
├
─
─
 
n
e
t
w
o
r
k
_
s
e
c
u
r
i
t
y
.
p
h
p


│
 
 
 
├
─
─
 
n
o
r
t
.
p
h
p


│
 
 
 
├
─
─
 
q
u
e
u
e
.
p
h
p


│
 
 
 
├
─
─
 
s
e
r
v
i
c
e
s
.
p
h
p


│
 
 
 
├
─
─
 
s
e
s
s
i
o
n
.
p
h
p


│
 
 
 
├
─
─
 
v
a
c
a
n
c
y
_
s
o
u
r
c
e
s
.
p
h
p


│
 
 
 
└
─
─
 
w
e
b
p
u
s
h
.
p
h
p
├── database/
│
 
 
 
├
─
─
 
d
a
t
a
/


│


 


 


 


│


 


 


 


└


─


─


 


m


u


n


i


c


i


p


i


o


s


.


c


s


v


│
 
 
 
├
─
─
 
f
a
c
t
o
r
i
e
s
/


│


 


 


 


│


 


 


 


└


─


─


 


U


s


e


r


F


a


c


t


o


r


y


.


p


h


p


│
 
 
 
├
─
─
 
m
i
g
r
a
t
i
o
n
s
/


│


 


 


 


│


 


 


 


├


─


─


 


0


0


0


1


_


0


1


_


0


1


_


0


0


0


0


0


0


_


c


r


e


a


t


e


_


u


s


e


r


s


_


t


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


0


0


0


1


_


0


1


_


0


1


_


0


0


0


0


0


1


_


c


r


e


a


t


e


_


c


a


c


h


e


_


t


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


0


0


0


1


_


0


1


_


0


1


_


0


0


0


0


0


2


_


c


r


e


a


t


e


_


j


o


b


s


_


t


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


0


3


_


1


4


4


2


2


8


_


c


r


e


a


t


e


_


j


o


b


s


_


t


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


0


8


_


0


0


0


0


0


1


_


a


d


d


_


g


e


o


g


r


a


p


h


i


c


_


f


i


e


l


d


s


_


t


o


_


v


a


c


a


n


c


i


e


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


1


0


_


0


0


0


0


0


1


_


c


r


e


a


t


e


_


m


u


n


i


c


i


p


a


l


i


t


i


e


s


_


t


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


1


0


_


0


0


0


0


0


2


_


c


r


e


a


t


e


_


g


e


o


g


r


a


p


h


y


_


i


m


p


o


r


t


_


s


t


a


t


u


s


_


t


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


1


4


_


2


2


0


0


0


0


_


a


d


d


_


v


a


c


a


n


c


y


_


a


v


a


i


l


a


b


i


l


i


t


y


_


m


o


n


i


t


o


r


i


n


g


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


1


5


_


0


0


0


0


0


1


_


c


r


e


a


t


e


_


l


i


n


k


e


d


i


n


_


p


o


s


t


_


c


a


n


d


i


d


a


t


e


s


_


t


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


1


9


_


0


0


0


0


0


1


_


e


x


p


a


n


d


_


m


u


n


i


c


i


p


a


l


i


t


y


_


r


e


g


i


o


n


_


c


o


d


e


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


1


9


_


0


0


0


0


0


1


_


m


o


v


e


_


l


i


n


k


e


d


i


n


_


c


a


n


d


i


d


a


t


e


s


_


t


o


_


a


u


t


o


m


a


t


i


c


_


p


u


b


l


i


c


a


t


i


o


n


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


2


2


_


1


1


0


0


0


0


_


c


r


e


a


t


e


_


l


i


n


k


e


d


i


n


_


j


o


b


_


s


c


a


n


s


_


t


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


2


4


_


1


6


0


0


0


0


_


a


d


d


_


e


m


a


i


l


_


a


p


p


l


i


c


a


t


i


o


n


_


c


h


a


n


n


e


l


s


_


t


o


_


v


a


c


a


n


c


i


e


s


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


2


0


2


6


_


1


1


_


2


7


_


1


2


0


0


0


0


_


a


d


d


_


s


o


u


r


c


e


_


c


l


a


s


s


i


f


i


c


a


t


i


o


n


_


t


o


_


v


a


c


a


n


c


i


e


s


_


t


a


b


l


e


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


2


0


2


6


_


1


2


_


0


4


_


0


0


0


0


0


1


_


c


r


e


a


t


e


_


p


u


s


h


_


n


o


t


i


f


i


c


a


t


i


o


n


_


t


a


b


l


e


s


.


p


h


p


│
 
 
 
├
─
─
 
s
e
e
d
e
r
s
/


│


 


 


 


│


 


 


 


├


─


─


 


D


a


t


a


b


a


s


e


S


e


e


d


e


r


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


V


a


c


a


n


c


y


S


e


e


d


e


r


.


p


h


p


│
 
 
 
└
─
─
 
.
g
i
t
i
g
n
o
r
e
├── docs/
│
 
 
 
├
─
─
 
A
p
l
i
c
a
t
i
v
o
P
W
A
.
m
d


│
 
 
 
├
─
─
 
A
r
q
u
i
t
e
t
u
r
a
E
F
l
u
x
o
D
e
D
a
d
o
s
.
m
d


│
 
 
 
├
─
─
 
A
t
u
a
l
i
z
a
c
o
e
s
R
e
c
e
n
t
e
s
.
m
d


│
 
 
 
├
─
─
 
A
u
t
o
m
a
c
a
o
E
T
e
s
t
e
s
.
m
d


│
 
 
 
├
─
─
 
C
o
l
e
t
a
E
I
n
t
e
g
r
a
c
a
o
D
e
V
a
g
a
s
.
m
d


│
 
 
 
├
─
─
 
C
o
l
e
t
a
P
u
b
l
i
c
a
c
o
e
s
L
i
n
k
e
d
I
n
.
m
d


│
 
 
 
├
─
─
 
C
o
n
s
e
n
t
i
m
e
n
t
o
E
A
t
r
i
b
u
i
c
a
o
.
m
d


│
 
 
 
├
─
─
 
d
e
t
e
c
c
a
o
-
d
e
-
r
e
d
e
s
-
s
u
s
p
e
i
t
a
s
.
m
d


│
 
 
 
├
─
─
 
E
s
t
r
u
t
u
r
a
D
o
P
r
o
j
e
t
o
.
m
d


│
 
 
 
├
─
─
 
E
s
t
r
u
t
u
r
a
D
o
P
r
o
j
e
t
o
.
m
d


│
 
 
 
├
─
─
 
E
x
p
i
r
a
c
a
o
D
e
A
n
u
n
c
i
o
s
.
m
d


│
 
 
 
├
─
─
 
F
o
n
t
e
s
G
u
p
y
R
e
c
e
n
t
e
s
.
m
d


│
 
 
 
├
─
─
 
F
o
n
t
e
s
I
B
M
E
M
i
c
r
o
s
o
f
t
.
m
d


│
 
 
 
├
─
─
 
F
u
n
c
i
o
n
a
l
i
d
a
d
e
s
D
o
P
o
r
t
a
l
.
m
d


│
 
 
 
├
─
─
 
I
n
s
t
a
l
a
c
a
o
E
C
o
n
f
i
g
u
r
a
c
a
o
.
m
d


│
 
 
 
├
─
─
 
I
n
t
e
g
r
a
c
a
o
A
b
l
e
r
.
m
d


│
 
 
 
├
─
─
 
L
o
c
a
l
i
z
a
c
a
o
E
R
e
g
i
o
n
a
l
i
z
a
c
a
o
.
m
d


│
 
 
 
├
─
─
 
N
o
t
i
f
i
c
a
c
o
e
s
E
A
n
a
l
y
t
i
c
s
.
m
d


│
 
 
 
├
─
─
 
P
a
g
i
n
a
s
D
e
E
r
r
o
P
a
d
r
o
n
i
z
a
d
a
s
.
m
d


│
 
 
 
├
─
─
 
R
e
g
r
a
s
D
e
E
l
e
g
i
b
i
l
i
d
a
d
e
.
m
d


│
 
 
 
├
─
─
 
R
e
s
p
o
n
s
a
b
i
l
i
d
a
d
e
E
L
i
m
i
t
a
c
o
e
s
.
m
d


│
 
 
 
├
─
─
 
S
e
g
u
r
a
n
c
a
D
e
R
e
d
e
E
L
o
c
a
l
i
z
a
c
a
o
.
m
d


│
 
 
 
├
─
─
 
T
e
c
n
o
l
o
g
i
a
s
U
t
i
l
i
z
a
d
a
s
.
m
d


│
 
 
 
├
─
─
 
V
e
r
i
f
i
c
a
c
a
o
D
e
D
i
s
p
o
n
i
b
i
l
i
d
a
d
e
.
m
d


│
 
 
 
├
─
─
 
V
i
s
a
o
G
e
r
a
l
D
a
A
p
l
i
c
a
c
a
o
.
m
d


│
 
 
 
└
─
─
 
W
o
r
k
f
l
o
w
s
G
i
t
H
u
b
A
c
t
i
o
n
s
.
m
d
├── ibge/
│
 
 
 
├
─
─
 
e
x
t
r
a
i
d
o
/


│


 


 


 


│


 


 


 


├


─


─


 


D


I


S


T


R


I


T


O


S


-


S


U


B


D


I


S


T


R


I


T


O


S


_


N


O


V


O


S


_


E


_


E


X


T


I


N


T


O


S


_


2


0


2


5


.


o


d


s






│


 


 


 


│


 


 


 


├


─


─


 


D


I


S


T


R


I


T


O


S


-


S


U


B


D


I


S


T


R


I


T


O


S


_


N


O


V


O


S


_


E


_


E


X


T


I


N


T


O


S


_


2


0


2


5


.


x


l


s






│


 


 


 


│


 


 


 


├


─


─


 


R


E


L


A


T


O


R


I


O


_


D


T


B


_


B


R


A


S


I


L


_


2


0


2


5


_


D


I


S


T


R


I


T


O


S


.


o


d


s






│


 


 


 


│


 


 


 


├


─


─


 


R


E


L


A


T


O


R


I


O


_


D


T


B


_


B


R


A


S


I


L


_


2


0


2


5


_


D


I


S


T


R


I


T


O


S


.


x


l


s






│


 


 


 


│


 


 


 


├


─


─


 


R


E


L


A


T


O


R


I


O


_


D


T


B


_


B


R


A


S


I


L


_


2


0


2


5


_


M


U


N


I


C


I


P


I


O


S


.


o


d


s






│


 


 


 


│


 


 


 


├


─


─


 


R


E


L


A


T


O


R


I


O


_


D


T


B


_


B


R


A


S


I


L


_


2


0


2


5


_


M


U


N


I


C


I


P


I


O


S


.


x


l


s






│


 


 


 


│


 


 


 


├


─


─


 


R


E


L


A


T


O


R


I


O


_


D


T


B


_


B


R


A


S


I


L


_


2


0


2


5


_


S


U


B


D


I


S


T


R


I


T


O


S


.


o


d


s






│


 


 


 


│


 


 


 


└


─


─


 


R


E


L


A


T


O


R


I


O


_


D


T


B


_


B


R


A


S


I


L


_


2


0


2


5


_


S


U


B


D


I


S


T


R


I


T


O


S


.


x


l


s


│
 
 
 
└
─
─
 
D
T
B
_
2
0
2
5
.
z
i
p
├── public/
│
 
 
 
├
─
─
 
i
c
o
n
s
/


│


 


 


 


│


 


 


 


├


─


─


 


a


p


p


l


e


-


t


o


u


c


h


-


i


c


o


n


.


p


n


g






│


 


 


 


│


 


 


 


├


─


─


 


i


c


o


n


-


1


9


2


.


p


n


g






│


 


 


 


│


 


 


 


├


─


─


 


i


c


o


n


-


5


1


2


.


p


n


g






│


 


 


 


│


 


 


 


├


─


─


 


i


c


o


n


-


m


a


s


k


a


b


l


e


-


1


9


2


.


p


n


g






│


 


 


 


│


 


 


 


├


─


─


 


i


c


o


n


-


m


a


s


k


a


b


l


e


-


5


1


2


.


p


n


g






│


 


 


 


│


 


 


 


└


─


─


 


i


c


o


n


-


m


a


s


k


a


b


l


e


.


s


v


g


│
 
 
 
├
─
─
 
j
s
/


│


 


 


 


│


 


 


 


├


─


─


 


a


n


a


l


y


t


i


c


s


.


j


s






│


 


 


 


│


 


 


 


└


─


─


 


p


u


s


h


.


j


s


│
 
 
 
├
─
─
 
s
c
r
e
e
n
s
h
o
t
s
/


│


 


 


 


│


 


 


 


├


─


─


 


c


e


l


u


l


a


r


.


p


n


g






│


 


 


 


│


 


 


 


└


─


─


 


c


o


m


p


u


t


a


d


o


r


.


p


n


g


│
 
 
 
├
─
─
 
.
h
t
a
c
c
e
s
s


│
 
 
 
├
─
─
 
f
a
v
i
c
o
n
.
i
c
o


│
 
 
 
├
─
─
 
f
a
v
i
c
o
n
.
s
v
g


│
 
 
 
├
─
─
 
i
n
d
e
x
.
p
h
p


│
 
 
 
├
─
─
 
m
a
n
i
f
e
s
t
.
w
e
b
m
a
n
i
f
e
s
t


│
 
 
 
├
─
─
 
o
f
f
l
i
n
e
.
h
t
m
l


│
 
 
 
├
─
─
 
r
o
b
o
t
s
.
t
x
t


│
 
 
 
└
─
─
 
s
w
.
j
s
├── resources/
│
 
 
 
├
─
─
 
c
s
s
/


│


 


 


 


│


 


 


 


└


─


─


 


a


p


p


.


c


s


s


│
 
 
 
├
─
─
 
j
s
/


│


 


 


 


│


 


 


 


└


─


─


 


a


p


p


.


j


s


│
 
 
 
└
─
─
 
v
i
e
w
s
/


│


 


 


 


 


 


 


 


├


─


─


 


e


r


r


o


r


s


/






│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






4






0






0






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






4






0






4






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






4






0






5






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






4






1






9






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






4






2






9






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






4






x






x






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






5






0






0






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






5






0






3






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






5






x






x






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






└






─






─






 






l






a






y






o






u






t






.






b






l






a






d






e






.






p






h






p






│


 


 


 


 


 


 


 


├


─


─


 


l


a


y


o


u


t


s


/






│






 






 






 






 






 






 






 






│






 






 






 






└






─






─






 






a






p






p






.






b






l






a






d






e






.






p






h






p






│


 


 


 


 


 


 


 


├


─


─


 


n


e


t


w


o


r


k


/






│






 






 






 






 






 






 






 






│






 






 






 






└






─






─






 






d






e






n






i






e






d






.






b






l






a






d






e






.






p






h






p






│


 


 


 


 


 


 


 


├


─


─


 


p


a


r


t


i


a


l


s


/






│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






l






o






c






a






t






i






o






n






-






r






e






f






r






e






s






h






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






p






w






a






-






h






e






a






d






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






└






─






─






 






p






w






a






-






r






e






g






i






s






t






e






r






.






b






l






a






d






e






.






p






h






p






│


 


 


 


 


 


 


 


├


─


─


 


v


a


c


a


n


c


i


e


s


/






│






 






 






 






 






 






 






 






│






 






 






 






├






─






─






 






i






n






d






e






x






.






b






l






a






d






e






.






p






h






p














│






 






 






 






 






 






 






 






│






 






 






 






└






─






─






 






s






h






o






w






.






b






l






a






d






e






.






p






h






p






│


 


 


 


 


 


 


 


└


─


─


 


w


e


l


c


o


m


e


.


b


l


a


d


e


.


p


h


p
├── routes/
│
 
 
 
├
─
─
 
c
o
n
s
o
l
e
.
p
h
p


│
 
 
 
└
─
─
 
w
e
b
.
p
h
p
├── scripts/
│
 
 
 
├
─
─
 
a
b
l
e
r
/


│


 


 


 


│


 


 


 


└


─


─


 


c


o


l


l


e


c


t


.


m


j


s


│
 
 
 
├
─
─
 
i
b
g
e
/


│


 


 


 


│


 


 


 


└


─


─


 


i


m


p


o


r


t


-


d


t


b


-


2


0


2


5


.


p


s


1


│
 
 
 
├
─
─
 
l
i
n
k
e
d
i
n
/


│


 


 


 


│


 


 


 


├


─


─


 


e


x


p


o


r


t


-


s


e


s


s


i


o


n


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


e


x


p


o


r


t


-


s


e


s


s


i


o


n


.


t


e


s


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


i


n


s


t


a


l


l


-


s


e


c


o


n


d


a


r


y


-


l


o


c


a


l


-


s


c


h


e


d


u


l


e


.


s


h






│


 


 


 


│


 


 


 


├


─


─


 


j


o


b


s


.


e


2


e


.


t


e


s


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


j


o


b


s


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


p


e


r


s


i


s


t


e


n


t


-


b


r


o


w


s


e


r


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


p


e


r


s


i


s


t


e


n


t


-


b


r


o


w


s


e


r


.


t


e


s


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


p


r


o


f


i


l


e


-


c


a


c


h


e


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


p


r


o


f


i


l


e


-


c


a


c


h


e


.


t


e


s


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


r


a


t


e


-


l


i


m


i


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


r


a


t


e


-


l


i


m


i


t


.


t


e


s


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


r


e


s


t


o


r


e


-


s


e


s


s


i


o


n


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


r


e


s


t


o


r


e


-


s


e


s


s


i


o


n


.


t


e


s


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


r


u


n


t


i


m


e


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


r


u


n


t


i


m


e


.


t


e


s


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


s


e


c


o


n


d


a


r


y


-


a


c


c


o


u


n


t


.


e


2


e


.


t


e


s


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


s


e


c


o


n


d


a


r


y


-


a


c


c


o


u


n


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


s


e


c


o


n


d


a


r


y


-


l


o


c


a


l


-


c


o


l


l


e


c


t


.


m


j


s






│


 


 


 


│


 


 


 


├


─


─


 


s


e


s


s


i


o


n


-


c


h


e


c


k


.


m


j


s






│


 


 


 


│


 


 


 


└


─


─


 


s


e


s


s


i


o


n


-


c


h


e


c


k


.


t


e


s


t


.


m


j


s


│
 
 
 
├
─
─
 
s
i
m
u
l
a
r
-
c
i
d
a
d
e
s
.
m
j
s


│
 
 
 
└
─
─
 
v
a
l
i
d
a
t
e
-
p
r
i
s
m
a
-
n
e
o
n
-
s
c
h
e
m
a
.
p
y
├── storage/
│
 
 
 
├
─
─
 
a
p
p
/


│


 


 


 


│


 


 


 


├


─


─


 


p


r


i


v


a


t


e


/






│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






.






g






i






t






i






g






n






o






r






e






│


 


 


 


│


 


 


 


├


─


─


 


p


u


b


l


i


c


/






│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






.






g






i






t






i






g






n






o






r






e






│


 


 


 


│


 


 


 


└


─


─


 


.


g


i


t


i


g


n


o


r


e


│
 
 
 
├
─
─
 
f
r
a
m
e
w
o
r
k
/


│


 


 


 


│


 


 


 


├


─


─


 


c


a


c


h


e


/






│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






d






a






t






a






/














│














 














 














 














│














 














 














 














│














 














 














 














│














 














 














 














└














─














─














 














.














g














i














t














i














g














n














o














r














e














│






 






 






 






│






 






 






 






│






 






 






 






├






─






─






 






l






o






c






k






s






/














│














 














 














 














│














 














 














 














│














 














 














 














│














 














 














 














└














─














─














 














.














g














i














t














i














g














n














o














r














e














│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






.






g






i






t






i






g






n






o






r






e






│


 


 


 


│


 


 


 


├


─


─


 


s


e


s


s


i


o


n


s


/






│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






.






g






i






t






i






g






n






o






r






e






│


 


 


 


│


 


 


 


├


─


─


 


t


e


s


t


i


n


g


/






│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






.






g






i






t






i






g






n






o






r






e






│


 


 


 


│


 


 


 


├


─


─


 


v


i


e


w


s


/






│






 






 






 






│






 






 






 






│






 






 






 






└






─






─






 






.






g






i






t






i






g






n






o






r






e






│


 


 


 


│


 


 


 


└


─


─


 


.


g


i


t


i


g


n


o


r


e


│
 
 
 
└
─
─
 
l
o
g
s
/


│


 


 


 


 


 


 


 


└


─


─


 


.


g


i


t


i


g


n


o


r


e
├── tests/
│
 
 
 
├
─
─
 
C
o
n
c
e
r
n
s
/


│


 


 


 


│


 


 


 


├


─


─


 


B


u


i


l


d


s


V


e


r


i


f


i


e


d


L


o


c


a


t


i


o


n


S


e


s


s


i


o


n


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


C


o


n


f


i


g


u


r


e


s


N


e


t


w


o


r


k


S


e


c


u


r


i


t


y


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


S


e


e


d


s


G


e


o


g


r


a


p


h


y


.


p


h


p


│
 
 
 
├
─
─
 
F
e
a
t
u
r
e
/


│


 


 


 


│


 


 


 


├


─


─


 


A


b


l


e


r


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


A


b


u


s


e


I


p


D


b


D


e


t


e


c


t


o


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


A


s


h


b


y


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


a


m


b


o


o


H


r


G


l


o


b


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


i


z


n


e


o


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


r


a


d


e


s


c


o


C


s


o


d


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


r


e


e


z


y


H


r


G


l


o


b


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


B


t


g


P


a


c


t


u


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


C


o


l


l


e


c


t


L


i


n


k


e


d


I


n


P


o


s


t


s


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


C


o


m


p


l


e


o


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


C


w


i


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


D


e


r


e


v


o


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


D


i


g


i


t


r


o


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


E


i


g


h


t


f


o


l


d


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


E


m


p


r


e


g


o


s


C


o


m


B


r


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


E


r


r


o


r


P


a


g


e


s


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


E


x


a


m


p


l


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


F


a


c


t


o


r


i


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


F


o


r


c


e


H


t


t


p


s


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


e


e


k


H


u


n


t


e


r


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


o


o


g


l


e


C


a


r


e


e


r


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


r


e


e


n


h


o


u


s


e


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


u


p


y


C


o


m


p


a


n


y


C


o


l


l


e


c


t


i


o


n


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


u


p


y


G


l


o


b


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


u


p


y


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


b


m


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


n


f


o


J


o


b


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


n


h


i


r


e


G


l


o


b


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


n


h


i


r


e


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


p


L


i


s


t


S


t


o


r


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


J


o


b


C


o


n


v


o


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


J


o


b


y


l


o


n


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


J


o


u


r


n


y


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


e


v


e


r


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


e


v


t


y


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


J


o


b


s


R


a


t


e


L


i


m


i


t


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


J


o


b


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


P


o


s


t


C


a


n


d


i


d


a


t


e


P


r


o


c


e


s


s


o


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


P


o


s


t


E


m


a


i


l


A


p


p


l


i


c


a


t


i


o


n


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


P


o


s


t


S


e


a


r


c


h


C


l


i


e


n


t


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


n


k


e


d


I


n


R


u


n


t


i


m


e


C


o


n


f


i


g


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


o


c


a


t


i


o


n


P


e


r


m


i


s


s


i


o


n


F


l


o


w


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


o


c


a


t


i


o


n


R


e


f


r


e


s


h


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


o


c


a


t


i


o


n


S


p


o


o


f


i


n


g


P


r


o


t


e


c


t


i


o


n


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


M


i


c


r


o


s


o


f


t


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


M


i


n


d


s


i


g


h


t


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


N


e


t


V


a


g


a


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


N


e


t


w


o


r


k


L


i


s


t


s


C


o


m


m


a


n


d


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


N


e


t


w


o


r


k


R


e


p


u


t


a


t


i


o


n


M


i


d


d


l


e


w


a


r


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


N


o


r


t


J


o


b


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


O


r


a


c


l


e


H


c


m


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


O


u


t


b


o


u


n


d


L


i


n


k


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


O


w


n


C


a


r


e


e


r


P


a


g


e


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


O


z


y


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


a


n


d


a


p


e


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


e


r


s


o


n


i


o


G


l


o


b


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


l


o


o


r


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


r


o


g


r


a


m


a


t


h


o


r


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


u


s


h


N


o


t


i


f


i


c


a


t


i


o


n


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


w


a


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


Q


u


i


c


k


i


n


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


a


d


a


n


c


y


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


a


d


a


r


T


e


c


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


a


t


e


L


i


m


i


t


i


n


g


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


e


c


r


u


t


A


i


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


e


g


i


o


n


a


l


i


z


a


t


i


o


n


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


i


p


p


l


i


n


g


G


l


o


b


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


R


j


E


m


p


r


e


g


o


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


e


n


i


o


r


H


c


m


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


e


n


s


e


d


i


a


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


m


a


r


t


R


e


c


r


u


i


t


e


r


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


o


l


i


d


e


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


S


u


c


c


e


s


s


F


a


c


t


o


r


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


T


a


l


e


n


t


b


r


a


n


d


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


T


e


a


m


t


a


i


l


o


r


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


T


o


t


v


s


A


t


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


T


r


a


k


s


t


a


r


H


i


r


e


G


l


o


b


a


l


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


U


t


m


A


t


t


r


i


b


u


t


i


o


n


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


C


o


n


t


r


o


l


l


e


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


E


m


a


i


l


A


p


p


l


i


c


a


t


i


o


n


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


I


m


p


o


r


t


e


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


L


i


n


k


C


h


e


c


k


e


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


g


a


s


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


W


e


l


c


o


m


e


A


c


c


e


p


t


a


n


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


W


o


r


k


a


b


l


e


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


W


o


r


k


d


a


y


S


o


u


r


c


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


Z


o


h


o


R


e


c


r


u


i


t


S


o


u


r


c


e


T


e


s


t


.


p


h


p


│
 
 
 
├
─
─
 
p
w
a
/


│


 


 


 


│


 


 


 


├


─


─


 


p


u


s


h


-


a


n


a


l


y


t


i


c


s


.


e


2


e


.


t


e


s


t


.


m


j


s






│


 


 


 


│


 


 


 


└


─


─


 


s


e


r


v


i


c


e


-


w


o


r


k


e


r


.


e


2


e


.


t


e


s


t


.


m


j


s


│
 
 
 
├
─
─
 
U
n
i
t
/


│


 


 


 


│


 


 


 


├


─


─


 


E


x


a


m


p


l


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


G


e


o


L


o


c


a


t


i


o


n


N


o


r


m


a


l


i


z


e


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


I


p


R


a


n


g


e


S


e


t


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


i


s


t


P


a


r


s


e


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


o


c


a


t


i


o


n


P


r


o


o


f


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


L


o


c


a


t


i


o


n


S


p


o


o


f


i


n


g


D


e


t


e


c


t


o


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


N


e


t


w


o


r


k


P


o


l


i


c


y


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


P


a


n


d


a


p


e


S


o


u


r


c


e


F


i


l


t


e


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


A


v


a


i


l


a


b


i


l


i


t


y


D


e


t


e


c


t


o


r


C


o


v


e


r


a


g


e


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


A


v


a


i


l


a


b


i


l


i


t


y


D


e


t


e


c


t


o


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


D


u


p


l


i


c


a


t


e


D


e


t


e


c


t


o


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


E


d


i


t


o


r


i


a


l


F


i


l


t


e


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


L


o


c


a


t


i


o


n


F


i


l


t


e


r


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


├


─


─


 


V


a


c


a


n


c


y


S


o


u


r


c


e


C


o


n


f


i


g


F


r


a


g


m


e


n


t


s


T


e


s


t


.


p


h


p






│


 


 


 


│


 


 


 


└


─


─


 


W


e


b


P


u


s


h


C


r


y


p


t


o


T


e


s


t


.


p


h


p


│
 
 
 
└
─
─
 
T
e
s
t
C
a
s
e
.
p
h
p
├── .editorconfig
├── .env.example
├── .env.testing.example
├── .gitattributes
├── .gitignore
├── .npmrc
├── AGENTS.md
├── artisan
├── CLAUDE.md
├── composer.json
├── composer.lock
├── Dockerfile
├── LICENSE
├── package-lock.json
├── package.json
├── phpunit.xml
├── README.md
├── render.yaml
└── vite.config.js
```
