#!/bin/bash
clear
dir=`pwd`
for i in * 
do
    if test -f $dir/$i
    then 
       nuevo=`echo $i | tr [:upper:] [:lower:]`
       mv $i $nuevo
       fi
done
