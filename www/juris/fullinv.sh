rm $1.lk1
rm $1.lk2
./mx $1 fst=@ stw=@ ln1=$1.lk1 ln2=$1.lk2 +fix -all now tell=100 
echo sorting $1.lk1...
sort -o $1.lk1 $1.lk1
echo sorting $1.lk2...
sort -o $1.lk2 $1.lk2
./ifload $1 $1.lk1 $1.lk2 +fix tell=1000 -reset -balan
rm $1.lk1
rm $1.lk2
